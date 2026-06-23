CREATE TABLE IF NOT EXISTS images
(
    id INTEGER PRIMARY KEY AUTOINCREMENT,

    relative_path TEXT NOT NULL UNIQUE,

    thumb TEXT NOT NULL,

    filename TEXT NOT NULL,

    folder TEXT NOT NULL,

    filesize INTEGER NOT NULL,

    modified INTEGER NOT NULL,

    width INTEGER NOT NULL,

    height INTEGER NOT NULL
);

CREATE INDEX IF NOT EXISTS idx_filename
ON images(filename);

CREATE INDEX IF NOT EXISTS idx_folder
ON images(folder);

CREATE INDEX IF NOT EXISTS idx_modified
ON images(modified);

CREATE INDEX IF NOT EXISTS idx_filesize
ON images(filesize);