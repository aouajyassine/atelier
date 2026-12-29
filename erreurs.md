=================================================================================================================================
1. Fatal error: Uncaught PDOException: SQLSTATE[42S02]: Base table or view not found: 1146 Table 'atelier.project' doesn't exist in /var/www/html/fonctions/base.php:7 Stack trace: #0 /var/www/html/fonctions/base.php(7): PDOStatement->execute(Array) #1 /var/www/html/fonctions/base.php(15): envoyer('select id , nom...', Array) #2 /var/www/html/test.php(6): lire('select id , nom...') #3 {main} thrown in /var/www/html/fonctions/base.php on line 7
=================================================================================================================================
-------------------------------------j'est n'est pas fait le call de fishier base.php dans test.php------------------------------
=================================================================================================================================
2.Warning: require_once(/var/www/html/fonctions/init.php): Failed to open stream: No such file or directory in /var/www/html/test.php on line 4

Fatal error: Uncaught Error: Failed opening required '/var/www/html/fonctions/init.php' (include_path='.:/usr/local/lib/php') in /var/www/html/test.php:4 Stack trace: #0 {main} thrown in /var/www/html/test.php on line 4
=================================================================================================================================
------------------------------------le chemin de file est incorrecte et aussi le nom de la fonction------------------------------
=================================================================================================================================
3. : Uncaught Error: Undefined constant "ETATS" in /var/www/html/vues/liste.php:5 Stack trace: #0 /var/www/html/init.php(6): require_once() #1 /var/www/html/index.php(5): require_once('/var/www/html/i...') #2 {main} thrown in
/var/www/html/vues/liste.php
on line 5
=================================================================================================================================
ETATS n'est pas defini donc j'ai allé au fishier basse.php et j'est la défifni par le code define("ETATS", ["à faire", "en cours", "terminée"]);
=================================================================================================================================
4. Fatal error: Uncaught Error: Call to undefined function e() in /var/www/html/vues/liste.php:6 Stack trace: #0 /var/www/html/init.php(6): require_once() #1 /var/www/html/index.php(5): require_once('/var/www/html/i...') #2 {main} thrown in /var/www/html/vues/liste.php on line 6


5. Parse error: syntax error, unexpected variable "$total" in /var/www/html/pannes/panne1.php on line 5

6. Fatal error: Uncaught Error: Call to undefined function date_valide() in /var/www/html/fonctions/taches.php:45 Stack trace: #0 /var/www/html/ajouter.php(11): valider_tache(Array) #1 {main} thrown in /var/www/html/fonctions/taches.php on line 45