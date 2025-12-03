# Arquivos para Deploy em Produção

## Correções aplicadas após migração cPanel → DirectAdmin

### 📁 Arquivos modificados:

1. **`src/.htaccess`**
   - ✅ Adicionado `favicon.ico` e `robots.txt` nas exclusões do rewrite
   - **Caminho completo:** `/src/.htaccess`
   - **Motivo:** Corrige erro 500 no favicon.ico

2. **`src/assets/js/upload/js/main.js`**
   - ✅ Adicionada verificação de existência do elemento #fileupload
   - ✅ Validação de URL antes de fazer requisições AJAX
   - **Caminho completo:** `/src/assets/js/upload/js/main.js`
   - **Motivo:** Corrige erro `[object Object]` na URL (403 Forbidden)

3. **`src/app/controllers/admin/PastasController.php`**
   - ✅ Adicionado header `Content-Type: application/json` em todos os métodos JSON
   - ✅ Melhorado tratamento de erros nos métodos `permissoes()` e `setPermissoesDefault()`
   - **Caminho completo:** `/src/app/controllers/admin/PastasController.php`
   - **Motivo:** Corrige erro 500 nas requisições POST (dashboard/pastas/add)

---

## 📋 Checklist de Deploy

### Opção 1: Upload Manual (FTP/SFTP)
```
✅ src/.htaccess
✅ src/assets/js/upload/js/main.js
✅ src/app/controllers/admin/PastasController.php
```

### Opção 2: Via Git (Recomendado)
```bash
# Adicionar arquivos modificados
git add src/.htaccess
git add src/assets/js/upload/js/main.js
git add src/app/controllers/admin/PastasController.php

# Commit
git commit -m "fix: correções migração cPanel para DirectAdmin"

# Push
git push origin main

# No servidor de produção
git pull origin main
```

---

## ⚠️ Observações Importantes

1. **Backup antes do deploy:**
   - Faça backup dos arquivos atuais em produção
   - Especialmente: `.htaccess` e `PastasController.php`

2. **Permissões:**
   - Verificar se o `.htaccess` tem permissões corretas (644)
   - Verificar se os arquivos PHP têm permissões corretas (644)

3. **Cache:**
   - Limpar cache do navegador após o deploy
   - Limpar cache do CodeIgniter se houver (`src/app/cache/`)

4. **Testes pós-deploy:**
   - ✅ Testar criação de pasta (POST /dashboard/pastas/add)
   - ✅ Testar upload de arquivos
   - ✅ Verificar se favicon.ico não retorna mais erro 500
   - ✅ Verificar se não há mais erro `[object Object]` no console

---

## 🔍 Verificação de Sucesso

Após o deploy, verificar no console do navegador:
- ❌ Não deve aparecer: `GET .../dashboard/[object%20Object] 403`
- ❌ Não deve aparecer: `GET .../favicon.ico 500`
- ❌ Não deve aparecer: `POST .../dashboard/pastas/add 500`
- ✅ Deve funcionar: Criação de pastas
- ✅ Deve funcionar: Upload de arquivos

