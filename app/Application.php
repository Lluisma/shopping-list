<?php

namespace App;

use Exception;

class Application {

	/**
	 * PDO object
	 * @var \PDO
	 */
	private $pdo;

	/**
	 * Initialize the object with a specified PDO object
	 * @param \PDO $pdo
	 */
	public function __construct($pdo) {
		$this->pdo = $pdo;
	}

	/**
	 * Get the last change date/time
	 * @return string|null The timestamp or null if not set
	 */
	public function getLastChangeDate() {
		$stmt = $this->pdo->query('SELECT timestamp FROM last_change WHERE id = 1');
		$row = $stmt->fetch(\PDO::FETCH_ASSOC);
		return $row ? $row['timestamp'] : null;
	}

	/**
	 * Set the current time as the last change date
	 * @return bool true if success and false on failure
	 */
	public function setLastChangeDate() {
		$sql = "UPDATE last_change SET timestamp = CURRENT_TIMESTAMP WHERE id = 1";
		$stmt = $this->pdo->prepare($sql);
		$result = $stmt->execute();
		if (!$result) {
			error_log("setLastChangeDate failed: " . print_r($stmt->errorInfo(), true));
		}
		return $result;
	}

}
