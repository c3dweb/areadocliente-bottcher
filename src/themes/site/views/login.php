<ion:partial view="common/header" />
<ion:page>
	<div class="back-azul pt10"></div>

    <div class="container pt70 pb70">
		<div class="row">
			<div class="col-md-6">
				<form class="form-signin validacao" action="<?= URL_GED ?>login/logar" method="post">
					<h1 class="form-signin-heading fazul fbold fmuli mb30">Já sou Cadastrado</h1>
					<p class="f16">Informe seu login e senha abaixo</p>

					<input type="text" class="w100 input-block-level" data-validate="email" type="email" placeholder="Email" name="email">
					<input type="password" class="w100 input-block-level" data-validate="texto" placeholder="Senha" name="senha">
					<label class="checkbox">
						<input type="checkbox" value="esqueci-minha-senha" id="esqueci_senha"> Esqueci minha senha
					</label>
					<button class="btn btn-large btn-primary" type="submit">Logar</button>
				</form>
			</div>

			<div class="col-md-6">
				<form class="form-signin validacao" action="<?= URL_GED ?>cadastro/add" method="post">
					<div class="row">
						<div class="col-md-12">
							<h2 class="form-signin-heading fazul fbold fmuli mb30">Não sou Cadastrado</h2>
							<p class="f16">Preencha seus dados para avaliação e aprovação</p>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<input type="text" class="w100 input-block-level" data-validate="texto" placeholder="Razão Social" name="empresa">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<input type="text" class="w100 mascara-cnpj input-block-level" data-validate="cnpj" placeholder="CNPJ" name="cnpj">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<input type="text" class="w100 input-block-level" data-validate="texto" placeholder="Nome do Responsável" name="nome">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<input class="w100 input-block-level" data-validate="email" type="email" placeholder="Email" name="email">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<input class="w100 input-block-level mascara-celular" data-validate="texto" type="tel" placeholder="Telefone" name="telefone">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<input type="text" class="w100 input-block-level" data-validate="texto" placeholder="Departamento" name="departamento" autocomplete="off">
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<button class="btn btn-large btn-primary mt10" type="submit">Enviar</button>
						</div>
					</div>
				</form>
			</div>
		</div>


	</div> <!-- /container -->

	<script>
		$(document).ready(function () {

		var site_url = $('#site-url').val();


		$('#esqueci_senha').change(function () {
			var form = $(this).parent().parent();
			if ($(this).is(':checked')) {
				$(this).parent().parent().find('input[type="password"]').attr("data-validate", "").fadeOut();
				$(this).parent().parent().find('button[type="submit"]').html('Solicitar nova senha!');
				form.attr('action', '<?php echo URL_GED;?>' + 'login/esqueci-senha');
			} else {
				$(this).parent().parent().find('input[type="password"]').attr("data-validate", "texto").fadeIn();
				$(this).parent().parent().find('button[type="submit"]').html('Logar');
				form.attr('action', '<?php echo URL_GED;?>' + 'login/logar');
			}
		});


	});
	</script>

</ion:page>
<ion:partial view="common/cta" />
<ion:partial view="common/footer" />
