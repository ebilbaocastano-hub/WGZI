<?php 

function getActivities(PDO $db): array
{
    return $db->query(
        'SELECT title, activity_date, capacity, associations.name AS namea, categories.name AS namec, activities.image AS argazkia FROM activities LEFT JOIN categories ON categories.id = activities.id LEFT JOIN associations ON associations.id = categories.id;'
    )->fetchAll();
}

function getCategories(PDO $db): array
{
    return $db->query(
        'SELECT name FROM categories;'
    )->fetchAll();
}

function getActivitiesByCategorie(PDO $db, int $kategoriaIzena): ?array
{
    $query = $db->prepare(
        'SELECT title, activity_date, capacity, associations.name AS namea, categories.name AS namec, activities.image AS argazkia 
FROM activities 
JOIN categories ON categories.id = activities.id 
JOIN associations ON associations.id = categories.id
WHERE categories.name = :name '
    );
    $query->execute(['name' => $kategoriaIzena]);
    $kategoriaActivity = $query->fetchAll();

    return $kategoriaActivity ?: null;
}

function getAssociations(PDO $db): array
{
    return $db->query(
        'SELECT name FROM associations'
    )->fetchAll();
}

function createActivity(PDO $db, string $title, string $data, string $plazaKopurua): void
{
    $query = $db->prepare(
        'INSERT INTO activities (title, activity_date, capacity) VALUES (:title, :activity_date, :capacity)'
    );
    $query->execute([
        'title' => $title,
        'activity_date' => $data,
        'capacity' => $plazaKopurua
    ]);
}
?>