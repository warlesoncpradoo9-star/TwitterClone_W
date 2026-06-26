<?php

// Verifica se o usuário está autenticado
session_start();

if(!isset($_SESSION['usuario']) || !isset($_SESSION['id_usuario'])){
    header('Location: index.php?erro=1');
    exit;
}

require_once('db.class.php');

$objDb = new db();
$link = $objDb->conecta_mysql();

$id_usuario = $_SESSION['id_usuario'];

$nome_pessoa = '';

if(isset($_POST['nome_pessoa'])){
    $nome_pessoa = mysqli_real_escape_string($link, $_POST['nome_pessoa']);
}

// Busca usuários pelo nome e verifica se já são seguidos
$sql = " SELECT 
            u.id,
            u.usuario,
            u.foto_perfil,

            (
                SELECT COUNT(*)
                FROM usuarios_seguidores us
                WHERE us.id_usuario = $id_usuario
                AND us.seguindo_id_usuario = u.id
            ) seguindo

         FROM usuarios u

         WHERE u.usuario LIKE '%$nome_pessoa%'
         AND u.id != $id_usuario ";

$resultado = mysqli_query($link, $sql);

if($resultado){

    while($registro = mysqli_fetch_array($resultado, MYSQLI_ASSOC)){

        $id_pessoa = $registro['id'];

        $usuario = htmlspecialchars($registro['usuario']);

        $foto = 'assets/imagens/avatar.png';

        if(!empty($registro['foto_perfil'])){
            $foto = $registro['foto_perfil'];
        }

?>

<div class="list-group-item usuario-card">

    <div class="topo-post">

        <div class="info-post">

            <img src="<?php echo $foto; ?>" class="avatar-post">

            <div>

                <h4 class="list-group-item-heading">
                    <?php echo $usuario; ?>
                </h4>

            </div>

        </div>

        <!-- Botões de seguir e deixar de seguir -->

        <div>

            <?php if($registro['seguindo'] == 0){ ?>

            <button type="button" class="btn btn-primary btn_seguir" id="btn_seguir_<?php echo $id_pessoa; ?>"
                data-id_usuario="<?php echo $id_pessoa; ?>">

                Seguir

            </button>

            <button type="button" class="btn btn-danger btn_deixar_seguir"
                id="btn_deixar_seguir_<?php echo $id_pessoa; ?>" data-id_usuario="<?php echo $id_pessoa; ?>"
                style="display:none;">

                Deixar de seguir

            </button>

            <?php } else { ?>

            <button type="button" class="btn btn-primary btn_seguir" id="btn_seguir_<?php echo $id_pessoa; ?>"
                data-id_usuario="<?php echo $id_pessoa; ?>" style="display:none;">

                Seguir

            </button>

            <button type="button" class="btn btn-danger btn_deixar_seguir"
                id="btn_deixar_seguir_<?php echo $id_pessoa; ?>" data-id_usuario="<?php echo $id_pessoa; ?>">

                Deixar de seguir

            </button>

            <?php } ?>

        </div>

    </div>

</div>

<?php

    }

}

?>