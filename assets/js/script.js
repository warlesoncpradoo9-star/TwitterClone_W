$(document).ready(function() {

    $('body').css('opacity', '1');

    $('#btn_tweet').hover(

        function() {

            $(this).addClass('btn-primary');

        },

        function() {

            $(this).removeClass('btn-primary');

        }

    );

    // CONTADOR

    $('#texto_tweet').on('input', function() {

        let limite = 140;

        let total = $(this).val().length;

        let restante = limite - total;

        $('#contador').text(restante + ' caracteres restantes');

    });

    // PUBLICAR

    $('#btn_tweet').click(function() {

        if ($('#texto_tweet').val().trim().length > 0) {

            $.ajax({

                url: 'inclui_tweet.php',

                method: 'post',

                data: $('#form_tweet').serialize(),

                success: function() {

                    $('#texto_tweet').val('');

                    $('#contador').text('140 caracteres restantes');

                    atualizaTweet();

                    atualizaPainel();

                    let totalTweets = parseInt($('#qtde_tweets').text());

                    $('#qtde_tweets').text(totalTweets + 1);

                }

            });

        }

    });

    // EXCLUIR

    let tweetExcluir = null;

    // ABRIR MODAL

    $('#tweets').on('click', '.btn_excluir', function() {

        tweetExcluir = $(this).data('id_tweet');

        $('#modalExcluir').fadeIn(200);

    });

    // CANCELAR 

    $('#cancelarExclusao').click(function() {

        $('#modalExcluir').fadeOut(200);

        tweetExcluir = null;

    });

    // CONFIRMAR 

    $('#confirmarExclusao').click(function() {

        if (tweetExcluir != null) {

            $.ajax({

                url: 'excluir_tweet.php',

                method: 'post',

                data: {
                    id_tweet: tweetExcluir
                },

                success: function() {

                    atualizaTweet();

                    atualizaPainel();

                    $('#modalExcluir').fadeOut(200);

                    tweetExcluir = null;

                }

            });

        }

    });

    // TIMELINE

    function atualizaTweet() {

        $.ajax({

            url: 'get_tweet.php',

            success: function(data) {

                $('#tweets').html(data);

            }

        });

    }

    // PAINEL

    function atualizaPainel() {

        $.ajax({

            url: 'get_totalizadores.php',

            success: function(data) {

                $('#painel_totalizadores').html(data);

            }

        });

    }

    atualizaTweet();

    atualizaPainel();

    // PESQUISAR PESSOAS 

    $('#btn_procurar_pessoa').click(function() {

        $.ajax({

            url: 'get_pessoas.php',

            method: 'post',

            data: $('#form_procurar_pessoas').serialize(),

            success: function(data) {

                $('#pessoas').html(data);

            }

        });

    });

    // ENTER PESQUISA 

    $('#nome_pessoa').keypress(function(e) {

        if (e.which == 13) {

            $('#btn_procurar_pessoa').click();

            return false;

        }

    });

    // SEGUIR 

    $('#pessoas').on('click', '.btn_seguir', function() {

        let id_usuario = $(this).data('id_usuario');

        $('#btn_seguir_' + id_usuario).hide();

        $('#btn_deixar_seguir_' + id_usuario).show();

        $.ajax({

            url: 'seguir.php',

            method: 'post',

            data: {
                seguir_id_usuario: id_usuario
            },

            success: function() {

                atualizaPainel();

            }

        });

    });

    // DEIXAR DE SEGUIR 

    $('#pessoas').on('click', '.btn_deixar_seguir', function() {

        let id_usuario = $(this).data('id_usuario');

        $('#btn_seguir_' + id_usuario).show();

        $('#btn_deixar_seguir_' + id_usuario).hide();

        $.ajax({

            url: 'deixar_seguir.php',

            method: 'post',

            data: {
                deixar_seguir_id_usuario: id_usuario
            },

            success: function() {

                atualizaPainel();

            }

        });

    });

    // MODAL AVATAR 

    $('#abrirAvatares').click(function(){

        $('#modalAvatares').fadeIn(200);

    });

    // TROCAR AVATAR 

    $(document).on('click', '.avatar-opcao', function(){

        let avatar = $(this).data('avatar');

        $.ajax({

            url: 'trocar_avatar.php',

            method: 'POST',

            data: {

                avatar: avatar

            },

            success: function(response){

                location.reload();

            },

            error: function(){

                alert('Erro ao trocar avatar');

            }

        });

    });

    // FECHAR MODAL 

    $('#modalAvatares').click(function(e){

        if(e.target.id == 'modalAvatares'){

            $('#modalAvatares').fadeOut(200);

        }

    });

});