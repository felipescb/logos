# Manual do Professor

Este guia detalha todas as funcionalidades disponíveis para **professores** na plataforma Rede Logos.

---

## Índice desta seção

1. [Painel do Professor](#painel-do-professor)
2. [Gerenciando Cursos](#gerenciando-cursos)
3. [Criando e Editando Aulas](#criando-e-editando-aulas)
4. [Criando e Editando Tarefas](#criando-e-editando-tarefas)
5. [Corrigindo Submissões](#corrigindo-submissoes)
6. [Avaliação em Lote](#avaliacao-em-lote)
7. [Anúncios](#anuncios)
8. [Acompanhamento de Estudantes](#acompanhamento-de-estudantes)
9. [Responsabilidade por Tarefas](#responsabilidade-por-tarefas)

---

## Painel do Professor

Após o login, você é direcionado ao **Painel do Professor**. Esta é sua página inicial.

### O que aparece no painel

| Elemento | Descrição |
|---------|-----------|
| **Meus Cursos** | Lista dos cursos que você leciona |
| **Submissões para Corrigir** | Trabalhos enviados pelos estudantes aguardando avaliação |
| **Histórico de Submissões** | Trabalhos que você já avaliou |
| **Cursos recentes** | Acesso rápido aos últimos cursos acessados (menu lateral) |

### Menu lateral

- **Meus Cursos** — lista de cursos
- **Submissões para Corrigir** — priorize esta opção quando houver trabalhos pendentes
- **Histórico de Submissões** — consultar correções anteriores
- **Cursos recentes** — atalhos para os 5 cursos mais recentes

---

## Gerenciando Cursos

### Estrutura do curso

Os cursos podem ser:

- **Simples (linear):** Curso → Aulas (sequência direta)
- **Modular:** Curso → Módulos → Aulas (cada módulo agrupa aulas e pode ter professor principal)

A estrutura é definida pelo **administrador** ao criar o curso.

### Abas de gestão

Ao abrir um curso, você verá abas ou seções para:

| Aba | Conteúdo |
|-----|----------|
| **Módulos e Aulas** | Conteúdo do curso, criação e edição de aulas |
| **Tarefas** | Exercícios, prazos, notas máximas |
| **Anúncios** | Comunicados aos estudantes |
| **Usuários** | Professores e estudantes do curso (conforme permissão) |
| **Estudantes** | Lista e progresso dos estudantes |

### Suas aulas vs. outras aulas

Em cursos com vários professores:

- **Minhas Aulas** — aulas que você pode editar (você é o professor do módulo ou responsável)
- **Outras Aulas** — aulas de outros professores (somente visualização)

O mesmo vale para tarefas: você só **corrige** as tarefas em que é o **professor responsável**.

---

## Criando e Editando Aulas

### Quando criar aulas

- Em cursos **simples**, as aulas são criadas diretamente no curso
- Em cursos **modulares**, as aulas são criadas dentro de cada módulo

### Campos da aula

| Campo | Obrigatório | Descrição |
|-------|-------------|-----------|
| **Título** | Sim | Nome da aula |
| **Conteúdo** | Sim | Texto explicativo (suporta formatação) |
| **URL do Vídeo** | Não | YouTube ou Google Meet |
| **Duração** | Não | Tempo estimado em minutos |
| **Imagem** | Não | JPG, PNG, GIF (máx. 2MB) |
| **Ordem** | Não | Posição na sequência |

### URLs de vídeo aceitas

- **YouTube:** `https://www.youtube.com/watch?v=...`, `https://youtu.be/...`
- **Google Meet:** links de gravações ou transmissões ao vivo

### Passo a passo

1. No curso, vá em **Módulos** ou **Aulas**
2. Clique em **Adicionar Aula** ou **Criar Nova Aula**
3. Preencha os campos
4. Clique em **Criar Aula** ou **Atualizar Aula**

### Arquivos da aula

Você pode anexar **arquivos** (PDFs, documentos, imagens) que os estudantes podem baixar. Use **Gerenciar Arquivos da Aula** na edição da aula.

---

## Criando e Editando Tarefas

### Campos da tarefa

| Campo | Obrigatório | Descrição |
|-------|-------------|-----------|
| **Título** | Sim | Nome da tarefa |
| **Descrição** | Sim | Instruções para os estudantes |
| **Aula associada** | Não | Vincula a tarefa a uma aula específica |
| **Data de vencimento** | Não | Prazo de entrega |
| **Nota máxima** | Sim | Valor máximo (ex.: 10) |
| **Professor responsável** | Não | Quem corrige (em cursos com vários professores) |

### Professor responsável

- Em cursos com **um professor**, você é automaticamente o responsável
- Em cursos **modulares**, o professor principal do módulo é o responsável pelas tarefas daquele módulo
- Em cursos com **vários professores**, escolha quem corrige cada tarefa

### Arquivos da tarefa

Você pode anexar **materiais** que os estudantes devem usar (enunciados, planilhas, etc.). Use **Gerenciar Arquivos da Tarefa**.

### Passo a passo

1. No curso, vá em **Tarefas**
2. Clique em **Adicionar Tarefa** ou **Criar Nova Tarefa**
3. Preencha os campos
4. Anexe arquivos, se necessário
5. Clique em **Criar Tarefa** ou **Atualizar Tarefa**

---

## Corrigindo Submissões

### Onde encontrar submissões pendentes

1. No menu lateral, clique em **Submissões para Corrigir**
2. As submissões aparecem **agrupadas por curso**
3. Cada item mostra: estudante, tarefa, curso

### Passo a passo para corrigir

1. Clique em **Avaliar** na submissão desejada
2. Leia a resposta do estudante (texto e arquivos anexados)
3. Informe a **nota** (até o valor máximo da tarefa)
4. Escreva **comentários/feedback** (recomendado)
5. Clique em **Salvar Nota**

### Visualização de arquivos

- Os arquivos enviados pelo estudante podem ser **baixados** ou visualizados
- Verifique todos os anexos antes de atribuir a nota

### Não vejo submissões para corrigir

Possíveis motivos:

- Você não é o **professor responsável** da tarefa
- Em cursos modulares, a tarefa pertence a outro módulo
- Nenhum estudante enviou ainda

---

## Avaliação em Lote

### Quando usar

- Quando várias submissões podem receber a **mesma nota** e **mesmo feedback**
- Ex.: exercício objetivo, critério único, ou quando você aplica o mesmo comentário a vários trabalhos

### Como funciona

1. Na tarefa, localize o botão **Avaliar em Lote** ou **Bulk Grade**
2. Informe a **nota** a ser aplicada
3. Informe o **feedback** (opcional) a ser aplicado a todas
4. Confirme a operação

### Cuidados

- A avaliação em lote aplica a **mesma nota** a todas as submissões selecionadas
- Use com critério para não padronizar incorretamente trabalhos diferentes

---

## Anúncios

### Para que servem

- Comunicar **novidades**, **prazos** e **avisos** aos estudantes
- Os anúncios aparecem na página do curso

### Tipos de anúncio

| Tipo | Uso recomendado |
|------|------------------|
| Informação | Comunicados gerais |
| Aviso | Mudanças de cronograma, lembretes |
| Sucesso | Conquistas, confirmações |
| Urgente | Ações que requerem atenção imediata |

### Prioridades

- **Baixa** — informativo, sem urgência
- **Normal** — deve ser lido em breve
- **Alta** — importante, requer atenção

### Passo a passo

1. No curso, vá na aba **Anúncios**
2. Clique em **Criar Anúncio**
3. Preencha **título** e **conteúdo**
4. Escolha **tipo** e **prioridade**
5. Defina **Expira em** (opcional) — data em que o anúncio deixa de ser exibido
6. Marque **Ativo** para publicar
7. Clique em **Salvar**

---

## Acompanhamento de Estudantes

### Lista de estudantes

1. No curso, vá em **Estudantes** ou **Lista de Estudantes**
2. Você verá uma tabela ou cards com:
   - Nome e e-mail
   - Aulas concluídas
   - Tarefas enviadas
   - Nota média
   - Percentual de progresso

### Detalhe do estudante

- Clique em um estudante para ver:
  - Aulas assistidas e concluídas
  - Submissões e notas
  - Histórico de atividades

### Uso pedagógico

- Identifique estudantes com **baixo progresso** ou **tarefas atrasadas**
- Use os **anúncios** para orientações gerais
- O feedback nas correções ajuda no acompanhamento individual

---

## Responsabilidade por Tarefas

### Quem corrige cada tarefa

| Situação | Quem corrige |
|----------|--------------|
| Curso com um professor | O próprio professor |
| Curso modular | Professor principal do módulo |
| Tarefa com professor responsável definido | O professor indicado no campo |
| Tarefa sem responsável | Primeiro professor do curso |

### Suas tarefas vs. outras tarefas

- **Suas Tarefas** — você pode corrigir as submissões
- **Outras Tarefas** — você pode visualizar, mas não corrigir

---

*Consulte também a seção [Dúvidas Frequentes](/manual/faq) para respostas a perguntas comuns.*
