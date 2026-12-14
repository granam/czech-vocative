#!/bin/bash
set -o errexit -o nounset -o pipefail

# The data has not changed upstream since this commit (2014-02-19); a newer one has to be reviewed first.
UPSTREAM_COMMIT=0d67ef6f12a8c7e1a512730518dc5aed56838a2f
IMPORT_DIR="$(cd "$(dirname "$0")" && pwd)"
trap 'rm -f "$IMPORT_DIR"/../data/*.tmp' EXIT

for data_file in man_suffixes man_vs_woman_suffixes woman_first_vs_last_name_suffixes; do
    curl --fail --silent --show-error \
        "https://raw.githubusercontent.com/Mimino666/vokativ/$UPSTREAM_COMMIT/vokativ/data/$data_file" |
        "$IMPORT_DIR/pickle_to_json.py" |
        "$IMPORT_DIR/json_to_serialized_php.php" > "$IMPORT_DIR/../data/$data_file.tmp"
    # Replaced only after the whole pipeline succeeded, so a failed import keeps the shipped data.
    mv "$IMPORT_DIR/../data/$data_file.tmp" "$IMPORT_DIR/../data/$data_file"
done
