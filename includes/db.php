<?php

declare(strict_types=1);

require_once __DIR__ . '/../config.php';

final class DB {
	private static ?PDO $pdo = null;

	public static function pdo(): PDO {
		if (self::$pdo === null) {
			$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
			$options = [
				PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
				PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
				PDO::ATTR_EMULATE_PREPARES => false,
			];
			try {
				self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
			} catch (PDOException $e) {
				// Auto-create database if missing (SQLSTATE[HY000] [1049])
				if (strpos($e->getMessage(), "Unknown database") !== false) {
					$dsnNoDb = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4';
					$temp = new PDO($dsnNoDb, DB_USER, DB_PASS, $options);
					$temp->exec('CREATE DATABASE IF NOT EXISTS `' . DB_NAME . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
					// Reconnect to the newly created database
					self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
				} else {
					throw $e;
				}
			}
		}
		return self::$pdo;
	}
}
