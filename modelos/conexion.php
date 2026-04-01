<?php
	include 'config.php';
	class Conexion
		{
			public static function conectar()
				{
					$link = new PDO(
						"mysql:host=localhost;dbname=sis_tv",
						"root",
						DB_PASS
					);
					$link->exec("set names utf8");
					return $link;
				}
		}