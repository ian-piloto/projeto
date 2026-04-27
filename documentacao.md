# DOCUMENTAÇÃO DO SISTEMA - SAEP 2024

## 1. Lista de Requisitos Funcionais

| ID | Requisito | Descrição |
|:---|:---|:---|
| **RF01** | Autenticação de Usuários | Permitir que usuários acessem o sistema via e-mail e senha, com tratamento de erros. |
| **RF02** | Menu Principal | Disponibilizar acesso às funções de cadastro, gestão e logout. |
| **RF03** | Cadastro de Produtos | Permitir inclusão, edição, exclusão e listagem de produtos com especificações técnicas. |
| **RF04** | Busca de Produtos | Filtro por termo de pesquisa na listagem de produtos. |
| **RF05** | Gestão de Estoque | Registrar entradas e saídas de produtos com data e responsável. |
| **RF06** | Ordenação de Estoque | Exibir lista de produtos em ordem alfabética utilizando algoritmo de ordenação manual. |
| **RF07** | Alerta de Estoque Mínimo | Emitir alerta automático se a saída de estoque deixar o produto abaixo do limite configurado. |
| **RF08** | Histórico de Movimentações | Registrar data, hora, quantidade e tipo em cada operação de estoque. |

## 2. Diagrama Entidade Relacionamento (DER)
O DER foi entregue em formato de imagem (`der_saep.png`) seguindo a modelagem lógica do banco de dados.

## 3. Script de Banco de Dados
O script SQL para criação e população do banco `saep_db` foi entregue como `saep_db.sql`.


### 8.1. Casos de Teste

| ID | Requisito Funcional | Caso de Teste | Resultado Esperado |
|:---|:---|:---|:---|
| **CT01** | Autenticação | Tentar login com e-mail inválido. | Sistema exibe mensagem de erro e redireciona ao login. |
| **CT02** | Cadastro de Produto | Inserir novo produto sem preencher nome. | Sistema exibe alerta "Preencha os campos obrigatórios". |
| **CT03** | Cadastro de Produto | Pesquisar por um termo existente (ex: "Dell"). | A tabela deve atualizar mostrando apenas os itens correspondentes. |
| **CT04** | Gestão de Estoque | Realizar saída que deixe o estoque abaixo do mínimo. | Sistema deve exibir um alerta automático de estoque baixo. |
| **CT05** | Gestão de Estoque | Verificar se a lista de produtos está em ordem alfabética. | Os produtos devem aparecer ordenados de A a Z na tabela. |

### 8.2. Ferramentas e Ambientes de Teste
-   **Ferramentas**: Navegador Google Chrome (DevTools) e Postman (opcional para APIs).
-   **Ambiente**: Servidor local Apache (XAMPP) rodando no Windows.

---

## 9. Lista de Requisitos de Infraestrutura

### 9.1. Componentes do Sistema
-   **9.1.1. SGBD**: MySQL Server (via MariaDB do XAMPP) v10.4.
-   **9.1.2. Linguagem de Programação**: PHP v8.2.12.
-   **9.1.3. Sistema Operacional**: Microsoft Windows 10/11 Pro.

---
*Assinado: Desenvolvedor Júnior (Antigravity)*
