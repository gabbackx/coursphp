<?php 

class TrackManager extends EntityManager
{
    public function persist(int $releaseId, string $title, int $duration): void
    {
        $request = $this->connection->prepare(query:'
        INSERT INTO tracks(title, duration, release_id) 
        VALUES(:title, :duration, :release_id
        ');
        $request->execute(params: [
            'title => $title',
            'duration => $duration',
            'release_id => release_id',
        ]);
    }

    public function find(int $id): array|false
    {
        $request = $this->connection->prepare('SELECT * FROM tracks WHERE id = :id');
        $request->execute(['id' => $id]);

        return $request->fetch();
    }

    public function findAll(): array
    {
        $request = $this->connection->query('SELECT * FROM tracks');

        return $request->fetchAll();
    }

    public function findByRelease(int $releaseId): array
    {
        $request = $this->connection->prepare('SELECT * FROM tracks WHERE release_id = :release_id');
        $request->execute(['release_id' => $releaseId]);

        return $request->fetchAll();
    }











}