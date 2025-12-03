# Resumo Técnico - Erro 500 após Migração cPanel → DirectAdmin

## 📋 Contexto

Após migração do servidor de **cPanel para DirectAdmin**, foram identificados 3 erros críticos na aplicação:

1. **Erro 403 Forbidden** - `GET /dashboard/[object%20Object]`
2. **Erro 500 Internal Server Error** - `GET /favicon.ico`
3. **Erro 500 Internal Server Error** - `POST /dashboard/pastas/add`

---

## 🔍 Análise dos Problemas

### Problema 1: Erro `[object Object]` na URL (403 Forbidden)

**Causa Raiz:**
- O arquivo `main.js` (jQuery File Upload) estava sendo carregado em todas as páginas do admin
- Tentava acessar `$('#fileupload').fileupload('option', 'url')` mesmo quando o elemento não existia
- Quando o elemento não existe ou não foi inicializado, retorna um objeto JavaScript que é convertido para string `[object Object]` na URL

**Impacto:**
- Erro no console do navegador
- Possível bloqueio de requisições AJAX

**Solução Aplicada:**
- Verificação de existência do elemento antes de usar
- Validação de tipo da URL (deve ser string)
- Try/catch para evitar erros não tratados

---

### Problema 2: Erro 500 no favicon.ico

**Causa Raiz:**
- O `.htaccess` estava redirecionando TODAS as requisições (incluindo arquivos estáticos) para o `index.php` do CodeIgniter
- O favicon.ico não estava na lista de exclusões do rewrite
- O CodeIgniter tentava processar o favicon.ico como uma rota, causando erro 500

**Impacto:**
- Erro 500 em cada requisição do favicon
- Possível impacto em performance (requisições desnecessárias)

**Solução Aplicada:**
- Adicionado `favicon.ico` e `robots.txt` na lista de exclusões do `.htaccess`

---

### Problema 3: Erro 500 no POST `/dashboard/pastas/add` ⚠️ **CRÍTICO**

**Causa Raiz (Hipóteses):**

#### Hipótese 1: Arquivo não atualizado em produção
- O arquivo `PastasController.php` pode não ter sido atualizado no servidor
- Versão antiga não tem os headers `Content-Type: application/json`
- DirectAdmin pode ter configurações diferentes que exigem headers explícitos

#### Hipótese 2: Problema no método `setPermissoesDefault()`
- Quando uma nova pasta é criada, o sistema tenta definir permissões padrão
- O método `getPermissoes()` pode retornar estrutura inesperada
- Se `$permissoes['usuarios']` não existir ou for null, o `foreach` causa erro fatal
- **Este é o erro mais provável**

#### Hipótese 3: Problema de banco de dados
- Conexão com banco pode estar diferente no DirectAdmin
- Permissões do usuário do banco podem estar incorretas
- Tabelas podem não existir ou ter estrutura diferente

#### Hipótese 4: Headers já enviados
- Se houver qualquer output antes do `header()`, causa erro fatal
- Espaços em branco antes de `<?php` ou depois de `?>`
- BOM (Byte Order Mark) no início do arquivo

**Impacto:**
- **CRÍTICO**: Usuários não conseguem criar novas pastas
- Funcionalidade principal do sistema está quebrada

**Soluções Aplicadas:**

1. **Validação e tratamento de erros melhorado:**
   ```php
   - Validação de nome obrigatório
   - Try/catch no setPermissoesDefault()
   - Verificação de estrutura de dados antes de processar
   - Log de erros para diagnóstico
   ```

2. **Headers JSON adicionados:**
   ```php
   header('Content-Type: application/json');
   ```
   - Necessário para DirectAdmin processar corretamente as respostas JSON

3. **Método `setPermissoesDefault()` robusto:**
   ```php
   - Verifica se getPermissoes() retornou dados válidos
   - Verifica se array 'usuarios' existe e não está vazio
   - Try/catch para capturar exceções
   - Não interrompe criação da pasta se permissões falharem
   ```

4. **Log habilitado temporariamente:**
   - `log_threshold` alterado de 0 para 1
   - Permite ver erros detalhados em `src/app/logs/log-YYYY-MM-DD.php`

---

## 🛠️ Correções Implementadas

### Arquivos Modificados:

1. **`src/.htaccess`**
   ```apache
   RewriteCond $1 !^(index\.php|img|css|js|user_guide|uploads|thumb|favicon\.ico|robots\.txt)
   ```
   - Adicionado `favicon.ico` e `robots.txt` nas exclusões

2. **`src/assets/js/upload/js/main.js`**
   ```javascript
   - Verificação de existência do elemento #fileupload
   - Validação de URL antes de fazer AJAX
   - Try/catch para erros
   ```

3. **`src/app/controllers/admin/PastasController.php`**
   ```php
   - Headers Content-Type em todos os métodos JSON
   - Validação de dados no método add()
   - Tratamento robusto de erros no setPermissoesDefault()
   - Log de erros para diagnóstico
   ```

4. **`src/app/config/config.php`**
   ```php
   $config['log_threshold'] = 1; // Habilitado temporariamente
   ```

---

## 🔬 Diagnóstico Necessário

### Para identificar a causa exata do erro 500:

1. **Verificar logs do CodeIgniter:**
   ```bash
   tail -50 src/app/logs/log-$(date +%Y-%m-%d).php
   ```

2. **Verificar logs do PHP/Apache:**
   ```bash
   tail -50 ~/domains/areadocliente.bottcher.com.br/logs/error_log
   ```

3. **Verificar se arquivo foi atualizado:**
   ```bash
   grep "Content-Type: application/json" src/app/controllers/admin/PastasController.php
   ```

4. **Testar sintaxe PHP:**
   ```bash
   php -l src/app/controllers/admin/PastasController.php
   ```

5. **Verificar banco de dados:**
   - Conexão está funcionando?
   - Tabelas `pastas` e `permissoes` existem?
   - Usuário tem permissões corretas?

---

## 📊 Status das Correções

| Problema | Status | Arquivo | Prioridade |
|----------|--------|---------|------------|
| `[object Object]` na URL | ✅ Corrigido | `main.js` | Média |
| Erro 500 favicon.ico | ✅ Corrigido | `.htaccess` | Baixa |
| Erro 500 POST pastas/add | ⚠️ Em diagnóstico | `PastasController.php` | **CRÍTICA** |

---

## 🚀 Próximos Passos

### Imediato (Hoje):
1. ✅ Fazer upload dos 3 arquivos corrigidos para produção
2. ⚠️ Executar script de diagnóstico via SSH
3. ⚠️ Verificar logs para identificar erro específico
4. ⚠️ Testar criação de pasta após deploy

### Curto Prazo (Esta Semana):
1. Confirmar que erro foi resolvido
2. Desabilitar log novamente (`log_threshold = 0`) após resolver
3. Documentar diferenças entre cPanel e DirectAdmin encontradas
4. Criar checklist de migração para futuras migrações

### Médio Prazo:
1. Adicionar testes automatizados para evitar regressões
2. Melhorar tratamento de erros em outros controllers
3. Padronizar respostas JSON em toda aplicação

---

## 💡 Lições Aprendidas

1. **Diferenças entre cPanel e DirectAdmin:**
   - DirectAdmin pode ser mais rigoroso com headers HTTP
   - Configurações de `.htaccess` podem ter comportamentos diferentes
   - Logs podem estar em locais diferentes

2. **Boas Práticas:**
   - Sempre validar dados antes de processar
   - Usar try/catch em operações críticas
   - Sempre definir headers explícitos em APIs JSON
   - Habilitar logs durante migrações

3. **Pontos de Atenção:**
   - Métodos privados que dependem de outros métodos podem falhar silenciosamente
   - Arrays podem não ter a estrutura esperada
   - Erros de banco de dados podem não ser visíveis sem logs

---

## 📝 Notas Técnicas

### Estrutura do Erro Provável:

```php
// Código problemático (antes):
if($retorno['erro'] == 0){
    $this->setPermissoesDefault($this->db->insert_id());
    // Se setPermissoesDefault() falhar com fatal error,
    // a pasta é criada mas a resposta JSON não é enviada
    // causando erro 500
}

// Código corrigido (depois):
if($retorno['erro'] == 0){
    try {
        $perm_result = $this->setPermissoesDefault($new_id);
        // Erro em permissões não impede criação da pasta
    } catch (Exception $e) {
        log_message('error', 'Exceção: ' . $e->getMessage());
    }
}
```

### Por que o erro acontece:

1. **Cenário:** Usuário cria pasta "Teste"
2. **Fluxo:**
   - `add()` recebe POST com `nome=Teste&pasta_id=`
   - Insere na tabela `pastas` ✅ (sucesso)
   - Chama `setPermissoesDefault()` com novo ID
   - `getPermissoes()` pode retornar estrutura inesperada
   - `foreach ($permissoes['usuarios'])` falha se `usuarios` não existir
   - **Fatal Error** → Erro 500
   - Resposta JSON nunca é enviada

---

## 🎯 Conclusão

O erro 500 no POST `/dashboard/pastas/add` é **crítico** e está impedindo a funcionalidade principal do sistema. As correções aplicadas devem resolver o problema, mas é **essencial** verificar os logs do servidor para confirmar a causa exata e garantir que não há outros problemas relacionados.

**Recomendação:** Fazer deploy imediato das correções e monitorar logs por 24-48h após o deploy.

---

**Documento gerado em:** $(date)
**Versão:** 1.0
**Autor:** Análise Técnica - Migração cPanel → DirectAdmin

