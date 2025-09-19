Sistema de Desenvolvimento - Quiz & Experiência
Projeto educacional desenvolvido para apresentar conceitos de desenvolvimento de sistemas através de uma experiência interativa com quiz personalizado.
Tecnologias Utilizadas
Frontend

HTML5
CSS3 personalizado
Bootstrap 5.3.0
JavaScript
Bootstrap Icons

Backend

PHP 8.0+
MySQL 8.0+
PDO para conexão com banco

Ferramentas

MySQL Workbench
XAMPP/WAMP
VS Code

Assistentes de IA Utilizados
Durante o desenvolvimento foram utilizados os seguintes assistentes para otimização e correção de código:

Claude (Anthropic) - Estruturação do código, design responsivo e debugging
ChatGPT (OpenAI) - Geração de ideias e validação de boas práticas
Blackbox AI - Code completion e análise de performance

Estrutura do Projeto
desenvolvimento-sistemas/
├── index.php              # Página inicial
├── experiencia.php        # Experiência pessoal
├── quiz.php              # Quiz interativo
├── salvarquiz.php        # Processamento das respostas
├── bd.php                # Configurações do banco
├── styles.css            # Estilos personalizados
└── database.sql          # Script do banco de dados
Como Executar
Pré-requisitos

XAMPP ou WAMP
MySQL Server
PHP 8.0+

Instalação

Clone o repositório

bashgit clone https://github.com/seu-usuario/desenvolvimento-sistemas.git

Configure o banco de dados


Abra o MySQL Workbench
Execute o script database.sql


Configure a conexão


Ajuste as credenciais no arquivo bd.php se necessário


Execute o projeto


Inicie o XAMPP/WAMP
Acesse http://localhost/desenvolvimento-sistemas/

Funcionalidades

Página Inicial: Conceitos de desenvolvimento de sistemas com exemplos de código
Experiência: Relato da trajetória durante o curso técnico
Quiz: Formulário interativo que coleta opiniões sobre professores, tecnologias e planos futuros
Design Responsivo: Funciona em desktop, tablet e mobile
Validação: Validação de formulário client-side e server-side
Segurança: Prepared statements para prevenir SQL injection

Licença
Este projeto está sob a licença MIT.
