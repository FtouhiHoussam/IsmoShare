<?php
if(isset($_GET) && !empty($_GET)){
    include("code-conexionAvecDB.php");
    #requete de la supprission
    $reqi = $db->prepare("DELETE FROM utilisateur WHERE ID_USER = ?");
    $r = $reqi->execute([$_GET['id_user']]);

    if($r){
        header("location:utilisateurs.php?msgy='utilisateur supprime avec sucess'");
        exit;
    }
    else header("location:utilisateurs.php?msge='erreur de supprission '");
    exit;

}
?>
