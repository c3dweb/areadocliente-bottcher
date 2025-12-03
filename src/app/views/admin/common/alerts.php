<!-- Formulário de pastas -->
<div id="form-pastas" class="modal hide" tabindex="-1" role="dialog" aria-labelledby="Cadastro de pastas" aria-hidden="true">
    <form action="<?= site_url('dashboard/pastas/add') ?>" method="post" class="validacao form-horizontal form-ajax">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h3 id="myModalLabel">Cadastro de pastas</h3>
        </div>
        <div class="modal-body">

            <div class="control-group">
                <label class="control-label" for="pasta-nome">Nome</label>
                <div class="controls">
                    <input type="text" id="pasta-nome" data-update="nome" name="nome" placeholder="Ex.: Documentos PDF">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="pasta-status">Status</label>
                <div class="controls">
                    <input type="checkbox" data-update="status" class="checkbox-button" id="pasta-status" name="status" value="1" data-labelauty="Inativo|Ativo">
                </div>
            </div>

        </div>
        <div class="modal-footer">
            <input type="hidden" id="form-pasta-id" name="pasta_id" />
            <button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
            <button class="btn btn-primary" type="submit">Salvar</button>
        </div>
    </form>
</div>

<!-- Formulário de pastas -->
<div id="permissoes-pastas" class="modal hide" tabindex="-1" role="dialog" aria-labelledby="Cadastro de pastas" aria-hidden="true">
    <form action="<?= site_url('dashboard/pastas/permissoes') ?>" method="post" class="validacao form-horizontal form-ajax">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h3 id="myModalLabel">Atribuir permissões</h3>
        </div>
        <div class="modal-body">
            <div class="control-group">
                <select id="select-permissoes" multiple='multiple' class="search-select" name="permissoes[]">

                </select>
            </div>
        </div>
        <div class="modal-footer">
            <input type="hidden" id="permissoes-pasta-id" name="pasta_id" />
            <button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
            <button class="btn btn-primary" type="submit">Salvar</button>
        </div>
    </form>
</div>

<!-- Formulário dos arquivos -->
<div id="form-arquivos" class="modal hide" tabindex="-1" role="dialog" aria-labelledby="Cadastro de pastas" aria-hidden="true">
    <form action="<?= site_url('dashboard/arquivos/add') ?>" method="post" class="validacao form-horizontal form-ajax">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h3 id="myModalLabel">Alterar de arquivos</h3>
        </div>
        <div class="modal-body">

            <div class="control-group">
                <label class="control-label" for="arquivo-nome">Titulo</label>
                <div class="controls">
                    <input type="text" id="arquivo-nome" data-update="titulo" name="titulo" placeholder="Ex.: Documentos PDF">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="arquivo-descricao">Descrição</label>
                <div class="controls">
                    <input type="text" id="arquivo-descricao" data-update="descricao" name="descricao" placeholder="Ex.: Contrato de administração">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="arquivo-pasta">Pasta</label>
                <div class="controls">
                    <select id="arquivo-pasta"  class="select-single" name="pasta">
                        <?php if (isset($arquivo_pastas)) { ?>
                            <?php foreach ($arquivo_pastas as $pasta) { ?>
                                <option value="<?= $pasta->ID ?>"><?= $pasta->NOME ?></option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>
            </div>

        </div>
        <div class="modal-footer">
            <input type="hidden" id="form-arquivo-id" name="arquivo_id" />
            <button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
            <button class="btn btn-primary" type="submit">Salvar</button>
        </div>
    </form>
</div>

<!-- Formulário de usuarios -->
<div id="form-usuarios" class="modal hide" tabindex="-1" role="dialog" aria-labelledby="Cadastro de pastas" aria-hidden="true">
    <form action="<?= site_url('dashboard/usuarios/add') ?>" method="post" class="validacao form-horizontal form-ajax">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h3 id="myModalLabel">Cadastro de usuarios</h3>
        </div>
        <div class="modal-body">

            <div class="control-group">
                <label class="control-label" for="usuario-nome">Nome</label>
                <div class="controls">
                    <input type="text" id="usuario-nome" data-update="nome" name="nome" placeholder="Nome do contato">
                </div>
            </div>
            
            <div class="control-group">
                <label class="control-label" for="usuario-empresa">Empresa</label>
                <div class="controls">
                    <input type="text" id="usuario-empresa" data-update="empresa" name="empresa" placeholder="Nome da Empresa">
                </div>
            </div>
            
            <div class="control-group">
                <label class="control-label" for="usuario-cnpj">Cnpj</label>
                <div class="controls">
                    <input type="text" id="usuario-cnpj" data-update="nome" name="cnpj" class="mascara-cnpj" placeholder="Somente numeros">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="usuario-departamento">Departamento</label>
                <div class="controls">
                    <input type="text" id="usuario-departamento" data-update="departamento" name="departamento" placeholder="Ex: Comercial">
                </div>
            </div>
            
             <div class="control-group">
                <label class="control-label" for="usuario-telefone">Telefone</label>
                <div class="controls">
                    <input type="text" id="usuario-telefone" data-update="nome" name="telefone" class="mascara-celular" placeholder="Somente numeros">
                </div>
            </div>
            
<!--            <div class="control-group">-->
<!--                <label class="control-label" for="usuario-endereco">Endereço</label>-->
<!--                <div class="controls">-->
<!--                    <input type="text" id="usuario-endereco" data-update="nome" name="endereco" placeholder="Ex: Av. XV de Novembro, 165">-->
<!--                </div>-->
<!--            </div>-->
            
<!--            <div class="control-group">-->
<!--                <label class="control-label" for="usuario-cidade">Cidade</label>-->
<!--                <div class="controls">-->
<!--                    <input type="text" id="usuario-cidade" data-update="nome" name="cidade" placeholder="Ex: Jundiaí">-->
<!--                </div>-->
<!--            </div>-->
            
<!--            <div class="control-group">-->
<!--                <label class="control-label" for="usuario-estado">Estado</label>-->
<!--                <div class="controls">-->
<!--                    <input type="text" id="usuario-estado" data-update="nome" name="estado" placeholder="Ex: São Paulo">-->
<!--                </div>-->
<!--            </div>-->
            
            <div class="control-group">
                <label class="control-label" for="usuario-tipo">Tipo</label>
                <div class="controls">
                    <select id="usuario-tipo"  class="select-single" name="tipo">
                        <option value="1">Administrador</option>
                        <option value="2">Cliente</option>
                    </select>
                </div>
            </div>
            
            <div class="control-group">
                <label class="control-label" for="usuario-email">E-mail</label>
                <div class="controls">
                    <input type="text" id="usuario-email" data-update="nome" name="email" placeholder="Ex: cliente@empresa.com.br">
                </div>
            </div>
            
            <div class="control-group">
                <label class="control-label" for="usuario-senha">Senha</label>
                <div class="controls">
                    <input type="password" id="usuario-senha" data-update="nome" name="senha" placeholder="Coloque senhas seguras">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="usuario-status">Status</label>
                <div class="controls">
                    <input type="checkbox" data-update="status" class="checkbox-button" id="usuario-status" name="status" value="1" data-labelauty="Inativo|Ativo">
                </div>
            </div>

        </div>
        <div class="modal-footer">
            <input type="hidden" id="form-usuario-id" name="usuario_id" />
            <button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
            <button class="btn btn-primary" type="submit">Salvar</button>
        </div>
    </form>
</div>

<!-- Alet para confirmação de exclusão -->
<div id="delete-alert" class="modal hide" tabindex="-1" role="dialog" aria-labelledby="Apagar registros" aria-hidden="true">
    <form action="" method="post" class="validacao form-horizontal form-ajax">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h3 id="myModalLabel">Atenção!</h3>
        </div>
        <div class="modal-body">
            Deseja realmente remover esse registro?
        </div>
        <div class="modal-footer">
            <input type="hidden" id="delete-id" name="id" />
            <button class="btn" data-dismiss="modal" aria-hidden="true">Fechar</button>
            <button class="btn btn-primary" type="submit">Salvar</button>
        </div>
    </form>
</div>

<input type="hidden" data-update="" data-action="" id="before-action" />