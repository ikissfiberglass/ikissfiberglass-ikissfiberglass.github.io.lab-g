<?php

namespace App\Controller;

use App\Model\MusicAlbum;

class MusicAlbumController
{
    public function indexAction(): void
    {
        $albums = MusicAlbum::findAll();
        require __DIR__ . '/../../templates/musicAlbum/index.php';
    }

    public function showAction(int $id): void
    {
        $album = MusicAlbum::find($id);
        if (!$album) {
            http_response_code(404);
            echo 'Album not found';
            return;
        }

        require __DIR__ . '/../../templates/musicAlbum/show.php';
    }


    public function createAction(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $album = new MusicAlbum();
            $album->setTitle($_POST['title'] ?? null);
            $album->setArtist($_POST['artist'] ?? null);
            $album->setYear((int)($_POST['year'] ?? null));
            $album->save();

            header('Location: ?action=album-index');
            exit;
        }

        require __DIR__ . '/../../templates/musicAlbum/create.php';
    }

    public function editAction(int $id): void
    {
        $album = MusicAlbum::find($id);
        if (!$album) {
            http_response_code(404);
            echo 'Album not found';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $album->setTitle($_POST['title'] ?? null);
            $album->setArtist($_POST['artist'] ?? null);
            $album->setYear((int)($_POST['year'] ?? null));
            $album->save();

            header('Location: ?action=album-show&id=' . $album->getId());
            exit;
        }

        require __DIR__ . '/../../templates/musicAlbum/edit.php';
    }

    public function deleteAction(int $id): void
    {
        $album = MusicAlbum::find($id);
        if ($album) {
            $album->delete();
        }

        header('Location: ?action=album-index');
        exit;
    }
}
