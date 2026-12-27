<?php
function get_posts(){
    global $db;
    
    // Utiliser LEFT JOIN au lieu de JOIN pour éviter de perdre des posts
    // si l'admin n'existe pas
    $req = $db->query("
        SELECT  posts.id,
                posts.title,
                posts.image,
                posts.date,
                posts.content,
                posts.writer,
                IFNULL(admins.name, 'BCPAD') as name
        FROM posts
        LEFT JOIN admins ON posts.writer = admins.email
        WHERE posts.posted = '1'
        ORDER BY posts.date DESC
        LIMIT 0, 2
    ");
    
    $results = array();
    while($rows = $req->fetchObject()){
        $results[] = $rows;
    }
    
    return $results;
}
?>

 