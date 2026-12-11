"""Named sample presets. Values are examples for the write-up."""

PRESETS = {
    'Base Notes': 'Preset Base Notes on the Steal a Brainrot page.',
    'Character List': 'Steal a Brainrot entry called Character List.',
    'Money Notes pux': 'Money Notes pux for Steal a Brainrot.',
}


def names():
    return list(PRESETS)


def get(name):
    return PRESETS[name]
# jqz8-12b4
