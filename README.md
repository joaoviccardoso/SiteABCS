# ABCS Informática & Sistemas

Site institucional da **ABCS Informática & Sistemas**, desenvolvido em PHP, com integração a banco de dados MySQL e funcionalidades para atendimento, consulta de boletos e apresentação das soluções da empresa.

O projeto reúne as principais informações institucionais, produtos, serviços e canais de atendimento da ABCS.

---

## Sobre o projeto

O site tem como objetivo apresentar a empresa, divulgar seus sistemas e facilitar o contato entre clientes e a equipe de atendimento.

Além das páginas institucionais, possui funcionalidades específicas para operações e serviços oferecidos aos clientes.

## Tecnologias utilizadas

| Tecnologia | Utilização |
|---|---|
| PHP | Desenvolvimento do back-end e processamento das páginas |
| MySQL | Armazenamento e consulta de informações |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e responsividade |
| JavaScript | Interações e funcionalidades do site |
| PHPMailer | Envio de e-mails pelo servidor SMTP |
| Dompdf | Geração de documentos PDF, incluindo boletos |
| MySQLi | Comunicação com o banco de dados |
| AOS | Animações durante a navegação |

## Estrutura do projeto

O projeto possui uma organização baseada em controllers, views e models, com um arquivo principal responsável pelo direcionamento das páginas.

Principais diretórios identificados:

```text
/
├── controller/
│   ├── homeController.php
│   ├── functionController.php
│   ├── apiController.php
│   ├── pageController.php
│   ├── ajudaController.php
│   └── restritoController.php
│
├── view/
│   ├── boleto/
│   │   └── include/
│   │       ├── funcoes_bancoob.php
│   │       └── layout_bancoob.php
│   └── [demais páginas e componentes]
│
├── model/
│   └── [modelos e regras de negócio]
│
├── css/
│   └── [arquivos de estilos]
│
├── js/
│   └── [arquivos JavaScript]
│
├── img/
│   └── [imagens e elementos visuais]
│
├── lib/
│   ├── PHPMailer/
│   └── dompdf/
│
├── const/
│   └── const.php
│
└── index.php
```

*Observação: a estrutura acima representa os diretórios identificados nos códigos analisados. Os demais arquivos e subdiretórios devem ser conferidos na estrutura completa do projeto.*

## Páginas e funcionalidades

### Páginas institucionais

- **Home:** apresentação da empresa, experiência, sistemas e serviços.
- **Sobre:** história, informações institucionais e apresentação da ABCS.
- **Sistemas:** divulgação das soluções desenvolvidas e comercializadas pela empresa.
- **ABCS Pay:** apresentação da solução de autoatendimento.
- **Manutenção:** informações sobre serviços de manutenção e suporte técnico.
- **Contato:** formulário e canais de atendimento.
- **Política de Privacidade:** informações sobre tratamento de dados pessoais e LGPD.
- **Ajuda:** central de orientações e perguntas frequentes.

### Funcionalidades para clientes

- **Consulta de boletos:** pesquisa de parcelas utilizando CPF ou CNPJ.
- **Emissão de boletos:** geração de documentos em PDF utilizando Dompdf.
- **Geração de senha:** funcionalidade para geração ou recuperação de acesso.
- **Downloads:** disponibilização de aplicativos e ferramentas.
- **Atendimento por e-mail:** envio de mensagens utilizando PHPMailer.
- **Acesso restrito:** área destinada a funcionalidades internas.
- **Suporte remoto:** direcionamento para ferramentas de acesso remoto.

## Sistemas apresentados

O site divulga as seguintes soluções:

- ABCS Premium
- ABCS Restaurante
- ABCS SysIn
- ABCS Mosaico
- ABCS Citrus
- ABCS Pay
- NF-e
- NFC-e
- CT-e
- MDF-e

## Roteamento

O arquivo `index.php` funciona como ponto central de entrada da aplicação.

Ele identifica a URL solicitada e direciona a requisição para o controller responsável.

Exemplos de rotas:

| Rota | Funcionalidade |
|---|---|
| `/` | Página inicial |
| `/sobre` | Institucional |
| `/sistemas` | Sistemas |
| `/pay` | ABCS Pay |
| `/contato` | Contato |
| `/privacidade` | Política de Privacidade |
| `/manutencao` | Serviços de manutenção |
| `/boleto` | Consulta de boletos |
| `/senha` | Geração de senha |
| `/downloads` | Downloads |
| `/ajuda` | Central de ajuda |
| `/restrito` | Área restrita |
| `/api` | Rotas de integração |

## Banco de dados

A aplicação utiliza MySQL para armazenar e consultar informações.

Entre as estruturas identificadas no código estão:

- **email:** armazenamento do histórico de mensagens enviadas pelo site.
- **boletoabcs:** consulta de informações financeiras e parcelas dos clientes.

A comunicação com o banco é realizada por meio da extensão MySQLi.

## Envio de e-mails

O sistema utiliza a biblioteca PHPMailer para realizar o envio de mensagens através de um servidor SMTP.

O processo contempla:

1. Recebimento das informações do formulário.
2. Registro da mensagem no banco de dados.
3. Envio do e-mail ao destinatário.
4. Atualização do registro após o envio.

## Geração de boletos

A funcionalidade de boletos utiliza a biblioteca Dompdf para gerar documentos PDF.

O processo contempla:

1. Consulta dos boletos pelo CPF ou CNPJ.
2. Identificação das parcelas em aberto.
3. Cálculo de juros e multas, quando aplicável.
4. Montagem dos dados bancários e do documento.
5. Geração do boleto em PDF.

## Instalação e execução local

### Requisitos

- Servidor Apache.
- PHP com suporte a MySQLi.
- MySQL ou MariaDB.
- Bibliotecas PHPMailer e Dompdf.
- Extensões PHP necessárias para as bibliotecas utilizadas.

### Configuração

1. Instale e configure o ambiente Apache e PHP.
2. Disponibilize os arquivos do projeto no diretório do servidor.
3. Configure a conexão com o banco de dados.
4. Verifique as configurações de SMTP para envio de e-mails.
5. Confirme os caminhos das bibliotecas e arquivos de configuração.
6. Configure o servidor para direcionar as requisições ao arquivo `index.php`.
7. Acesse o endereço local configurado para visualizar o site.

## Configurações importantes

As configurações de conexão e demais constantes da aplicação estão relacionadas ao arquivo:

```text
const/const.php
```

As configurações de SMTP e banco de dados devem ser mantidas em arquivos protegidos, fora do acesso público, e nunca publicadas diretamente no repositório.

## Observações para manutenção

- Manter a separação entre controllers, views e models sempre que possível.
- Evitar consultas SQL diretamente nas páginas de visualização.
- Utilizar consultas preparadas para operações no banco de dados.
- Validar e sanitizar os dados recebidos dos formulários.
- Manter as bibliotecas atualizadas.
- Não armazenar senhas ou credenciais diretamente nos arquivos versionados.
- Realizar testes após alterações nas rotas e funcionalidades.

---

**ABCS Informática & Sistemas**

Tecnologia, sistemas e soluções para empresas.