<?php

namespace App\Model;

use App\Service\Config;

class MusicAlbum
{
    private ?int $id = null;
    private ?string $title = null;
    private ?string $artist = null;
    private ?int $year = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): MusicAlbum
    {
        $this->id = $id;
        return $this;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): MusicAlbum
    {
        $this->title = $title;
        return $this;
    }

    public function getArtist(): ?string
    {
        return $this->artist;
    }

    public function setArtist(?string $artist): MusicAlbum
    {
        $this->artist = $artist;
        return $this;
    }

    public function getYear(): ?int
    {
        return $this->year;
    }

    public function setYear(?int $year): MusicAlbum
    {
        $this->year = $year;
        return $this;
    }

    public static function fromArray($array): MusicAlbum
    {
        $album = new self();
        $album->fill($array);
        return $album;
    }

    public function fill($array): MusicAlbum
    {
        if (isset($array['id']) && !$this->getId()) {
            $this->setId($array['id']);
        }
        if (isset($array['title'])) {
            $this->setTitle($array['title']);
        }
        if (isset($array['artist'])) {
            $this->setArtist($array['artist']);
        }
        if (isset($array['year'])) {
            $this->setYear((int)$array['year']);
        }

        return $this;
    }


    public static function findAll(): array
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM music_album';
        $statement = $pdo->prepare($sql);
        $statement->execute();

        $albums = [];
        $albumsArray = $statement->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($albumsArray as $albumArray) {
            $albums[] = self::fromArray($albumArray);
        }

        return $albums;
    }

    public static function find($id): ?MusicAlbum
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));
        $sql = 'SELECT * FROM music_album WHERE id = :id';
        $statement = $pdo->prepare($sql);
        $statement->execute(['id' => $id]);

        $albumArray = $statement->fetch(\PDO::FETCH_ASSOC);
        if (!$albumArray) {
            return null;
        }


        return self::fromArray($albumArray);
    }

    public function save(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));

        if (!$this->getId()) {
            $sql = "INSERT INTO music_album (title, artist, year) VALUES (:title, :artist, :year)";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                'title' => $this->getTitle(),
                'artist' => $this->getArtist(),
                'year' => $this->getYear(),
            ]);

            $this->setId($pdo->lastInsertId());
        } else {
            $sql = "UPDATE music_album SET title = :title, artist = :artist, year = :year WHERE id = :id";
            $statement = $pdo->prepare($sql);
            $statement->execute([
                ':title' => $this->getTitle(),
                ':artist' => $this->getArtist(),
                ':year' => $this->getYear(),
                ':id' => $this->getId(),
            ]);
        }
    }


    public function delete(): void
    {
        $pdo = new \PDO(Config::get('db_dsn'), Config::get('db_user'), Config::get('db_pass'));

        $sql = "DELETE FROM music_album WHERE id = :id";
        $statement = $pdo->prepare($sql);
        $statement->execute([':id' => $this->getId()]);

        $this->setId(null);
        $this->setTitle(null);
        $this->setArtist(null);
        $this->setYear(null);
    }



}