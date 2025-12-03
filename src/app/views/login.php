<div class="container">
    <div class="logo-login">
        <img src="<?= URL_SITE ?>themes/site/assets/img/logo.png" />
    </div>
    <form class="form-signin validacao" action="<?= site_url('login/logar') ?>" method="post">
        <h2 class="form-signin-heading">Login</h2>
        <input type="text" class="input-block-level validacao" type="email" placeholder="Email" name="email">
        <input type="password" class="input-block-level" placeholder="Senha" name="senha">
        <label class="checkbox">
            <input type="checkbox" value="esqueci-minha-senha" id="esqueci_senha"> Esqueci minha senha
        </label>
        <button class="btn btn-large btn-primary" type="submit">Logar</button>
    </form>

</div> <!-- /container -->
