<?php

require_once __DIR__ . '/../db/conectiondb.php';

/*
 * FUNTZIO OROKORRAK
 */

/**
 * HTMLn testua modu seguruan erakusten du.
 *
 * @param mixed $value Erakutsi beharreko balioa.
 * @return string HTMLrako escapaturiko testua.
 */
function liburutegiaEscape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Erabiltzaileak saioa hasi ez badu, hasierako orrira bidaltzen du.
 *
 * @return void
 */
function requireAuthenticatedUser(): void
{
    if (!isset($_SESSION['erabiltzailea'])) {
        header('Location: index.php');
        exit;
    }
}

/**
 * Liburutegiko datu-basearekin konexioa irekitzen du.
 *
 * @return PDO Datu-base konexioa.
 */
function libraryDatabase(): PDO
{
    return connectDB('db_liburutegia');
}

/**
 * Saioko CSRF tokena sortu edo dagoena itzultzen du.
 *
 * @return string Formularioetan erabiltzeko tokena.
 */
function getCsrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Formularioko CSRF tokena egiaztatzen du saioko tokenarekin.
 *
 * @param mixed $token Formularioak bidalitako tokena.
 * @return bool Tokenak bat badatoz true.
 */
function isValidCsrfToken($token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Saioa ixten du eta erabiltzailea hasierako orrira bidaltzen du.
 *
 * @return void
 */
function logoutLibraryUser(): void
{
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

/*
 * INDEX.PHP-REN FUNTZIOAK
 */

/**
 * Erabiltzailearen kredentzialak egiaztatu eta izena itzultzen du.
 *
 * @param PDO $db Datu-base konexioa.
 * @param string $username Erabiltzaile izena.
 * @param string $password Pasahitza.
 * @return string|null Kontuko erabiltzaile izena, edo null datuak okerrak badira.
 */
function authenticateLibraryUser(PDO $db, string $username, string $password): ?string
{
    $query = $db->prepare(
        'SELECT erabiltzaile_izena FROM erabiltzaileak WHERE erabiltzaile_izena = :erabiltzailea AND pasahitza = :pasahitza'
    );
    $query->execute([
        'erabiltzailea' => $username,
        'pasahitza' => $password,
    ]);

    $account = $query->fetch();
    return $account ? $account['erabiltzaile_izena'] : null;
}

/*
 * LIBURUBERRIASORTU.PHP-REN FUNTZIOAK
 */

/**
 * Liburu berri bat gordetzen du.
 *
 * @param PDO $db Datu-base konexioa.
 * @param string $title Liburuaren izenburua.
 * @param string $author Liburuaren autorea.
 * @param string $available Eskuragarritasuna: true edo false.
 * @return void
 */
function createLibraryBook(PDO $db, string $title, string $author, string $available): void
{
    $query = $db->prepare(
        'INSERT INTO liburuak (titulua, autorea, eskuragarri) VALUES (:izenburua, :autorea, :eskuragarri)'
    );
    $query->execute([
        'izenburua' => $title,
        'autorea' => $author,
        'eskuragarri' => $available === 'true' ? 1 : 0,
    ]);
}

/*
 * LIBURUKONTSULTA.PHP-REN FUNTZIOAK
 */

/**
 * Liburu guztiak kodearen arabera ordenatuta itzultzen ditu.
 *
 * @param PDO $db Datu-base konexioa.
 * @return array Liburu erregistroak.
 */
function getLibraryBooks(PDO $db): array
{
    return $db->query(
        'SELECT kodea, titulua, autorea, eskuragarri FROM liburuak ORDER BY kodea'
    )->fetchAll();
}

/**
 * Kode jakin bateko liburua aurkitzen du.
 *
 * @param PDO $db Datu-base konexioa.
 * @param int $bookId Bilatu beharreko liburuaren kodea.
 * @return array|null Liburua aurkituz gero, edo null bestela.
 */
function getLibraryBookById(PDO $db, int $bookId): ?array
{
    $query = $db->prepare(
        'SELECT kodea, titulua, autorea, eskuragarri FROM liburuak WHERE kodea = :kodea'
    );
    $query->execute(['kodea' => $bookId]);
    $book = $query->fetch();

    return $book ?: null;
}

/**
 * Liburu baten datuak eguneratzen ditu.
 *
 * @param PDO $db Datu-base konexioa.
 * @param int $bookId Eguneratu beharreko liburuaren kodea.
 * @param string $title Izenburu berria.
 * @param string $author Autore berria.
 * @param string $available Eskuragarritasuna: 0 edo 1.
 * @return void
 */
function updateLibraryBook(PDO $db, int $bookId, string $title, string $author, string $available): void
{
    $query = $db->prepare(
        'UPDATE liburuak SET titulua = :titulua, autorea = :autorea, eskuragarri = :eskuragarri WHERE kodea = :kodea'
    );
    $query->execute([
        'titulua' => $title,
        'autorea' => $author,
        'eskuragarri' => $available,
        'kodea' => $bookId,
    ]);
}

/**
 * Liburu bat ezabatzen du bere kodea erabiliz.
 *
 * @param PDO $db Datu-base konexioa.
 * @param int $bookId Ezabatu beharreko liburuaren kodea.
 * @return void
 */
function deleteLibraryBook(PDO $db, int $bookId): void
{
    $query = $db->prepare('DELETE FROM liburuak WHERE kodea = :kodea');
    $query->execute(['kodea' => $bookId]);
}

/*
 * BILATZAILEA.PHP-REN FUNTZIOAK
 */

/**
 * Izenburua, autorea eta eskuragarritasuna erabiliz liburuak bilatzen ditu.
 *
 * Eremu hutsak ez dira bilaketa-irizpidetzat hartzen; testu-irizpideek
 * bat-etortze partziala onartzen dute.
 *
 * @param PDO $db Datu-base konexioa.
 * @param string $title Izenburuaren bilaketa-testua.
 * @param string $author Autorearen bilaketa-testua.
 * @param string $available Eskuragarritasuna: hutsik, 0 edo 1.
 * @return array Bilaketarekin bat datozen liburuak.
 */
function searchLibraryBooks(PDO $db, string $title, string $author, string $available): array
{
    $sql = 'SELECT kodea, titulua, autorea, eskuragarri FROM liburuak WHERE 1 = 1';
    $parameters = [];

    if ($title !== '') {
        $sql .= ' AND titulua LIKE :titulua';
        $parameters['titulua'] = '%' . $title . '%';
    }

    if ($author !== '') {
        $sql .= ' AND autorea LIKE :autorea';
        $parameters['autorea'] = '%' . $author . '%';
    }

    if ($available !== '') {
        $sql .= ' AND eskuragarri = :eskuragarri';
        $parameters['eskuragarri'] = $available;
    }

    $sql .= ' ORDER BY kodea';
    $query = $db->prepare($sql);
    $query->execute($parameters);

    return $query->fetchAll();
}

/**
 * Bilatzailearen irizpideak irakurtzeko moduko testu bihurtzen ditu.
 *
 * @param string $title Izenburuaren irizpidea.
 * @param string $author Autorearen irizpidea.
 * @param string $available Eskuragarritasunaren irizpidea.
 * @return array Irizpide aktiboen deskribapenak.
 */
function describeLibrarySearch(string $title, string $author, string $available): array
{
    $criteria = [];

    if ($title !== '') {
        $criteria[] = 'Izenburua: ' . $title;
    }

    if ($author !== '') {
        $criteria[] = 'Autorea: ' . $author;
    }

    if ($available !== '') {
        $criteria[] = 'Erabilgarri: ' . ($available === '1' ? 'Bai' : 'Ez');
    }

    return $criteria;
}
