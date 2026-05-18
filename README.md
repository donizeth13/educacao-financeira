# Sistema de Educação Financeira

Este é um sistema web para gerenciamento de metas financeiras e cálculos básicos, desenvolvido em PHP com MySQL.

## 🚀 Como Usar

### Opção 1: Servidor Local Completo (Recomendado)
Para usar todas as funcionalidades do sistema, você precisa de um servidor PHP:

1. **Instalar PHP** (se não tiver):
   ```bash
   # No macOS, você pode instalar via Homebrew:
   /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
   brew install php
   ```

2. **Instalar MySQL** (se não tiver):
   ```bash
   brew install mysql
   brew services start mysql
   ```

3. **Configurar o banco de dados**:
   - Importe o arquivo `banco/educacao-financeira.sql`
   - Configure a conexão em `config/conexao.php`

4. **Executar o servidor**:
   ```bash
   cd /caminho/para/o/projeto
   php -S localhost:8000
   ```

5. **Acessar**: Abra `http://localhost:8000` no navegador

### Opção 2: Teste do Tema (Rápido)
Para testar apenas o tema escuro sem precisar de PHP/MySQL:

1. Abra o arquivo `dashboard_html.html` no navegador
2. Clique no botão **🌙 Tema** para alternar entre claro/escuro
3. Clique no botão **⚡ Contraste** para alto contraste

## 🎨 Tema Escuro

O sistema inclui um tema escuro completo com:

- **Alternância automática**: O tema escolhido é lembrado
- **Alto contraste**: Opção adicional para melhor acessibilidade
- **Interface responsiva**: Funciona em desktop e mobile

### Como funciona o tema:
1. Clique no botão **🌙 Tema** no canto superior direito
2. O fundo muda para um gradiente azul escuro
3. Cards e textos se adaptam automaticamente
4. A preferência é salva no navegador

## 📁 Estrutura do Projeto

```
/
├── index.php          # Página inicial
├── login.php          # Login do usuário
├── cadastro.php       # Cadastro de novos usuários
├── dashboard.php      # Painel principal
├── metas.php          # Gerenciamento de metas
├── calculadora.php    # Calculadora financeira
├── metas_salvas.php   # Lista de metas salvas
├── logout.php         # Logout do sistema
├── config/
│   └── conexao.php    # Configuração do banco de dados
├── css/
│   └── style.css      # Estilos CSS (incluindo temas)
├── js/                # Scripts JavaScript (se houver)
├── img/               # Imagens
└── banco/
    └── educacao-financeira.sql  # Script do banco de dados
```

## 🛠️ Tecnologias Utilizadas

- **Backend**: PHP 7+
- **Banco de dados**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **Estilos**: CSS Grid/Flexbox, Gradientes, Tema escuro

## 🔧 Resolução de Problemas

### Tema escuro não funciona
- **Sintoma**: Botões de tema não respondem
- **Causa**: Arquivos PHP abertos diretamente no navegador (sem servidor)
- **Solução**: Use um servidor PHP ou abra `dashboard_html.html` para teste

### Erro de conexão com banco
- Verifique se o MySQL está rodando
- Confirme as credenciais em `config/conexao.php`

### Páginas não carregam
- Certifique-se de que o PHP está instalado
- Execute `php -S localhost:8000` na pasta do projeto

## 📞 Suporte

Para dúvidas ou problemas, verifique:
1. Se o PHP está instalado: `php --version`
2. Se o MySQL está rodando: `brew services list`
3. Se as portas estão livres: `lsof -i :8000`# educacao-financeira
