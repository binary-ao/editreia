<?php

/*
 * Ponto de entrada para desenvolvimento local em http://localhost/editreia/ (XAMPP).
 * Delega no front controller real da aplicação (app/public/index.php).
 * Em produção o domínio aponta directamente para app/public e este ficheiro não é usado.
 */
require __DIR__.'/app/public/index.php';
