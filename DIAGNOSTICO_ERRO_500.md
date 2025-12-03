# Diagnóstico Erro 500 - POST /dashboard/pastas/add

## 🔍 Verificações via SSH

### 1. Verificar Logs do PHP/Apache (DirectAdmin)

```bash
# Logs de erro do PHP (comum no DirectAdmin)
tail -f /usr/local/apache/logs/error_log
# ou
tail -f /var/log/apache2/error.log
# ou
tail -f ~/logs/error_log

# Logs específicos do domínio (DirectAdmin)
tail -f ~/domains/areadocliente.bottcher.com.br/logs/error_log
tail -f ~/domains/areadocliente.bottcher.com.br/logs/error.log

# Logs do PHP-FPM (se estiver usando)
tail -f /var/log/php-fpm/error.log
```

### 2. Verificar se arquivos foram atualizados em produção

```bash
# Verificar data de modificação do PastasController
ls -lh /caminho/para/producao/src/app/controllers/admin/PastasController.php

# Verificar conteúdo do método add() (deve ter header Content-Type)
grep -A 5 "public function add" /caminho/para/producao/src/app/controllers/admin/PastasController.php | head -20

# Verificar se tem header Content-Type
grep "Content-Type: application/json" /caminho/para/producao/src/app/controllers/admin/PastasController.php
```

### 3. Habilitar Log Temporariamente

Editar `src/app/config/config.php`:
```php
// Mudar de:
$config['log_threshold'] = 0;

// Para:
$config['log_threshold'] = 1; // Habilita apenas erros
```

Depois verificar:
```bash
tail -f src/app/logs/log-$(date +%Y-%m-%d).php
```

### 4. Verificar Permissões

```bash
# Verificar permissões dos arquivos
ls -la src/app/controllers/admin/PastasController.php
ls -la src/app/logs/

# Se necessário, corrigir permissões
chmod 644 src/app/controllers/admin/PastasController.php
chmod 755 src/app/logs/
chmod 666 src/app/logs/log-*.php
```

### 5. Testar Diretamente o Controller

Criar arquivo de teste `test_pastas.php` na raiz:
```php
<?php
// Teste direto do método add
$_POST['nome'] = 'Teste';
$_POST['pasta_id'] = '';
$_POST['status'] = '1';

// Incluir bootstrap do CodeIgniter
require_once('src/index.php');
```

---

## 🐛 Possíveis Causas do Erro 500

1. **Arquivo não foi atualizado em produção**
   - Verificar data de modificação
   - Verificar conteúdo do arquivo

2. **Problema com banco de dados**
   - Verificar conexão
   - Verificar se tabela `pastas` existe
   - Verificar permissões do usuário do banco

3. **Problema com método `setPermissoesDefault()`**
   - Este método pode estar causando erro se `getPermissoes()` retornar algo inesperado

4. **Problema com headers já enviados**
   - Se houver output antes do header, causa erro

5. **Problema de permissões de arquivo**
   - Arquivo sem permissão de leitura

---

## ✅ Solução Rápida - Adicionar Debug Temporário

Adicionar no início do método `add()`:

```php
public function add($id_pasta = false) {
    // DEBUG TEMPORÁRIO
    error_log("PastasController::add() chamado");
    error_log("POST data: " . print_r($_POST, true));
    
    $jquery = false;
    // ... resto do código
```

Isso vai aparecer no error_log do PHP mesmo com log_threshold = 0.

