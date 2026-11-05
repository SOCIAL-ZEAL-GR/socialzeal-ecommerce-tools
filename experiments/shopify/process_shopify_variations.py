#!/usr/bin/env python3
"""
Process a Shopify Google Shopping export and collapse variant rows so that
only the first option (e.g. colour) remains. Rows that differ only by size
are deduplicated, keeping the most relevant variant (preferring in-stock
items). The resulting feed keeps Shopify's tab-delimited format.
"""

from __future__ import annotations

import argparse
import csv
import glob
import os
from collections import OrderedDict
from typing import Dict, Iterable, List, Optional, Tuple


def parse_args() -> argparse.Namespace:
    parser = argparse.ArgumentParser(
        description=(
            "Collapse Shopify variant rows to keep a single row per option1 "
            "(e.g. colour) while preserving Google Shopping export format."
        )
    )
    parser.add_argument(
        "input_path",
        nargs="?",
        help=(
            "Path to the original Shopify Google Shopping export (.txt). "
            "If omitted, --input-dir/--pattern will be used to auto-detect the latest file."
        ),
    )
    parser.add_argument(
        "-o",
        "--output",
        dest="output_path",
        help=(
            "Path to write the processed file. "
            "Overrides any value provided via --output-name."
        ),
    )
    parser.add_argument(
        "--output-name",
        default="google_final.csv",
        help=(
            "Filename to use when generating output alongside the detected input file. "
            "Ignored when --output is specified."
        ),
    )
    parser.add_argument(
        "--input-dir",
        default=".",
        help="Directory to search when auto-detecting the latest export file.",
    )
    parser.add_argument(
        "--pattern",
        default="Google_Shopping_*.txt",
        help="Glob pattern for auto-detecting the latest export file.",
    )
    return parser.parse_args()


def derive_output_path(
    input_path: str,
    explicit_output: str | None,
    default_name: str,
) -> str:
    if explicit_output:
        return explicit_output

    directory = os.path.dirname(os.path.abspath(input_path))
    return os.path.join(directory, default_name)


def find_latest_matching_file(directory: str, pattern: str) -> Optional[str]:
    full_pattern = os.path.join(directory, pattern)
    matches = glob.glob(full_pattern)
    if not matches:
        return None
    matches.sort(key=os.path.getmtime, reverse=True)
    return matches[0]


def strip_size_from_title(title: str) -> str:
    """
    Remove the trailing " / SIZE" part from titles that look like
    "<name> - <colour> / <size>". Returns the original title when the pattern
    is not detected.
    """
    if not title:
        return title

    left, sep, right = title.rpartition(" / ")
    if not sep:
        return title

    if " - " not in left:
        return title

    size_segment = right.strip()
    if not size_segment:
        return title

    return left.strip()


def normalise_link(link: str) -> str:
    """
    Drop Shopify variant query parameters (e.g. ?variant=123) to point to the
    parent product URL.
    """
    if not link:
        return link

    variant_marker = "?variant="
    idx = link.find(variant_marker)
    if idx == -1:
        return link
    return link[:idx]


def load_rows(path: str) -> Tuple[Iterable[str], Iterable[Dict[str, str]]]:
    with open(path, "r", encoding="utf-8", newline="") as fh:
        reader = csv.DictReader(
            fh,
            delimiter="\t",
            quoting=csv.QUOTE_ALL,
        )
        fieldnames = reader.fieldnames
        if not fieldnames:
            raise ValueError("Input file appears to be empty or malformed.")
        rows = list(reader)
    return fieldnames, rows


def deduplicate_rows(
    rows: Iterable[Dict[str, str]]
) -> List[Dict[str, str]]:
    """
    Deduplicate rows so that only one entry per (item_group_id, option1 title)
    remains. Preference is given to variants that are marked as in-stock.
    """
    deduped: "OrderedDict[str, Dict[str, str]]" = OrderedDict()

    for row in rows:
        original_title = row.get("title", "")
        collapsed_title = strip_size_from_title(original_title)
        group_id = row.get("item_group_id") or row.get("id", "")

        key = f"{group_id}||{collapsed_title}"

        # Normalise fields regardless of whether this row wins.
        row["title"] = collapsed_title
        row["link"] = normalise_link(row.get("link", ""))

        for field in ("size", "size_type", "size_system"):
            if field in row:
                row[field] = ""

        # When multiple rows share the same key, prefer in-stock entries.
        existing = deduped.get(key)
        if existing is None:
            deduped[key] = row
            continue

        availability = row.get("availability", "").lower()
        existing_availability = existing.get("availability", "").lower()

        if availability == "in stock" and existing_availability != "in stock":
            deduped[key] = row

    return list(deduped.values())


def write_rows(
    path: str,
    fieldnames: Iterable[str],
    rows: Iterable[Dict[str, str]],
) -> None:
    os.makedirs(os.path.dirname(os.path.abspath(path)), exist_ok=True)
    with open(path, "w", encoding="utf-8", newline="") as fh:
        writer = csv.DictWriter(
            fh,
            fieldnames=fieldnames,
            delimiter="\t",
            quoting=csv.QUOTE_ALL,
        )
        writer.writeheader()
        for row in rows:
            writer.writerow(row)


def main() -> None:
    args = parse_args()
    input_path = args.input_path
    if not input_path:
        input_path = find_latest_matching_file(args.input_dir, args.pattern)
        if not input_path:
            raise SystemExit(
                f"No files matched pattern '{args.pattern}' in '{args.input_dir}'."
            )
        print(f"Detected latest export: {input_path}")

    output_path = derive_output_path(input_path, args.output_path, args.output_name)

    fieldnames, rows = load_rows(input_path)
    processed_rows = deduplicate_rows(rows)
    write_rows(output_path, fieldnames, processed_rows)

    print(f"Wrote {len(processed_rows)} rows to {output_path}")


if __name__ == "__main__":
    main()
