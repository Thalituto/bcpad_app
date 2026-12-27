<?php
function get_post(){
    global $db;
    
    // Vérifier si l'ID existe
    if(!isset($_GET['id']) || empty($_GET['id'])){
        return false;
    }
    
    // Sécuriser l'ID
    $id = intval($_GET['id']);
    
    // Requête avec LEFT JOIN et posted='1' (comme dans get_posts)
    $req = $db->query("
        SELECT  posts.id,
                posts.title,
                posts.image,
                posts.content,
                posts.date,
                posts.writer,
                IFNULL(admins.name, 'BCPAD') as name
        FROM posts
        LEFT JOIN admins ON posts.writer = admins.email
        WHERE posts.id = '$id'
        AND posts.posted = '1'
    ");
    
    $result = $req->fetchObject();
    
    // Si pas de résultat, retourner false
    if(!$result){
        return false;
    }
    
    // Si le nom est toujours vide, forcer "BCPAD"
    if(empty($result->name)){
        $result->name = 'BCPAD';
    }
    
    return $result;
}
?>