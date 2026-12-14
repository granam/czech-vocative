#!/usr/bin/python3 -I

import io
import json
import pickle
import sys


class DataOnlyUnpickler(pickle.Unpickler):
    """Unpickling a foreign file can run any code through its globals; plain dicts of strings need none."""

    def find_class(self, module, name):
        raise pickle.UnpicklingError(f"refusing to load global {module}.{name}")


data = DataOnlyUnpickler(io.BytesIO(sys.stdin.buffer.read())).load()
print(json.dumps(data))
