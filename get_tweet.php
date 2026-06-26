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

$id_usuario = intval($_SESSION['id_usuario']);

// Busca os tweets do usuário e das pessoas seguidas
$sql = "SELECT 

            t.id_tweet,
            t.id_usuario,
            t.tweet,
            t.data_inclusao,

            u.usuario,
            u.foto_perfil

        FROM tweet AS t

        JOIN usuarios AS u
            ON (t.id_usuario = u.id)

        WHERE 

            t.id_usuario = $id_usuario

            OR EXISTS (

                SELECT 1
                FROM usuarios_seguidores
                WHERE 

                    id_usuario = $id_usuario

                    AND seguindo_id_usuario = t.id_usuario

            )

        ORDER BY data_inclusao DESC";

$resultado = mysqli_query($link, $sql);

while($registro = mysqli_fetch_assoc($resultado)){

    $id_tweet = $registro['id_tweet'];

    $tweet = htmlspecialchars($registro['tweet']);

    $data = $registro['data_inclusao'];

    $usuario = htmlspecialchars($registro['usuario']);

    $foto = 'assets/imagens/avatar.png';

    if(isset($registro['foto_perfil']) && !empty($registro['foto_perfil'])){

        $foto = $registro['foto_perfil'];

    }

?>

<div class="list-group-item post-card">

    <div class="topo-post">

        <div class="info-post">

            <img src="<?php echo $foto; ?>" class="avatar-post">

            <div>

                <h4 class="list-group-item-heading">

                    <?php echo $usuario; ?>

                    <small>

                        · <?php echo $data; ?>

                    </small>

                </h4>

            </div>

        </div>

        <!-- Botão para excluir o próprio tweet -->

        <?php if($registro['id_usuario'] == $id_usuario){ ?>

        <button class="btn_excluir" data-id_tweet="<?php echo $id_tweet; ?>">

            <span class="glyphicon glyphicon-trash"></span>

        </button>

        <?php } ?>

    </div>

    <!-- Conteúdo da publicação -->

    <p class="list-group-item-text texto-post">

        <?php echo nl2br($tweet); ?>

    </p>

</div>

<?php } ?>