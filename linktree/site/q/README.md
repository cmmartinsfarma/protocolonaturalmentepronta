# Quebra-Nozes 2026 — página do chaveiro NFC

Primeira versão da página que abre quando o chaveiro é aproximado do celular.

## Prévia

A página é publicada em `linktree/site/q/` (domínio `dracarolinamartins.com`, na Hostinger).
Como a ativação é controlada pelo servidor, a prévia usa o app Node, não um servidor
estático qualquer:

```powershell
$env:QN_PREVIEW_KEY="teste"; npm start
```

Abra `http://localhost:3000/q`. Para ver a tela bloqueada:
`http://localhost:3000/q?preview_state=locked&key=teste`.

## O que editar

Tudo o que muda com frequência está no bloco `CONFIG`, no fim de `index.html`:

```js
const CONFIG = {
  desconto: "10%",
  validade: "31 de janeiro de 2027",
  validadeCurta: "31/01/2027",
  whatsapp: "5516992133717",
  eventoFim: "2026-12-19T23:59:59-03:00"
};
```

- Trocar `10%` por `20%` atualiza a página e a mensagem do WhatsApp.
- A data de `eventoFim` ativa o estado pós-evento ("Obrigada por essa noite") **e** deve ficar igual a `QN_ACTIVATION_END` (ver "Janela de ativação").
- A oferta é apresentada como um presente da Dra. Carolina Martins; o cupom detalha a validade e a apresentação do chaveiro.

## Identidade visual

A página segue o cartaz do evento: azul-meia-noite, veludo bordô, dourado e papel pergaminho (marfim quente, sem o rosado anterior), com serifa clássica, molduras finas e o título "O Quebra-Nozes" no cabeçalho.

## Placeholders para completar

- **Logo da escola:** já incluído em `assets/liberte-dance-studio.png`, com fundo transparente e recorte. Aparece em destaque no cartão do finale.
- **Teatro:** o cartaz atualizado informa **Teatro Pedro II · Ribeirão Preto**. O endereço completo ainda não foi informado.
- **Fotos:** não haverá galeria pós-apresentação. O finale traz o crédito da escola, sem imagens do espetáculo.
- **Mensagem da Dra.:** a seção biográfica foi removida para enxugar a página. Há espaço para um vídeo curto no hero (boas-vindas + oferta), com o retrato atual como capa; falta definir o roteiro e receber o arquivo.
- **Oferta:** validar o percentual e as regras com a clínica.

A página está com `noindex,nofollow` no HTML e recebe `X-Robots-Tag: noindex, nofollow`
do servidor. Ela não deve aparecer no Google e não deve ser compartilhada como link público.

## Modo app (PWA)

Os botões **"Instalar como app"** e **"Compartilhar página"** foram removidos: a página
não deve ser divulgada como link público. O manifest e o service worker continuam no ar,
então quem quiser ainda pode instalar pelo menu do navegador — a página abre no modo
standalone, exatamente igual ao navegador.

- `manifest.start_url` é a própria página (`./`); não existe mais modo `?app=1`.
- `manifest.shortcuts` (Android, long-press do ícone): **Ver o presente** e **Realização**.

## Abertura de cortina

A primeira visita da sessão abre com uma cortina de veludo bordô e o título do festival em dourado. A cortina se abre sozinha em ~1,8s (ou com um toque), e o hero entra logo depois.

- aparece uma vez por sessão (`sessionStorage["qn:overture"] = "v1"`);
- desligada com `prefers-reduced-motion`;
- `?overture=1` força a abertura e `?overture=0` desliga, para testar;
- roda num script próprio, logo após a cortina, para não depender do restante do JavaScript.

## Snow Fall (Originkit)

O site recebe o componente **Snow Fall** da Originkit, um canvas de neve com o preset devolvido pelo MCP.

- fonte original em `originkit/snowfall.tsx` (sem alterações); a página usa a variante `originkit/snowfall-flakes.tsx`, derivada dela, que desenha flocos de 6 braços em vez de pontos e adiciona rotação;
- camada fixa em todo o site, em dourado `#D2AE6C`, porque o branco desapareceria no pergaminho;
- 360 flocos no desktop e 180 no celular, tamanho 2–4,5 e opacidade 20–60%; bundle em `assets/snowfall.js`, carregado depois que a página fica ociosa;
- não roda no modo app nem com `prefers-reduced-motion`;
- detalhes de build e atribuição em `originkit/README.md`.

A faixa de programa ficou só com data e sessões; o rótulo “Programa de sala” e os marcadores de ato saíram.

## Retrato

O hero usa o retrato original em `assets/carolina.webp`, sem tratamento de cor. Os acentos da página (títulos e CTA) usam o bordô profundo do evento, em vez do rosé anterior; o retrato fica limpo no arco, sem selo sobreposto.

## Mascote

O mascote usa o Quebra-Nozes fotorrealista em `assets/nutcracker-ultra.webp`, gerado a partir da descrição do personagem e recortado com fundo transparente. `assets/nutcracker.svg` fica como versão vetorial de reserva.

- mensagem e inclinação mudam por seção (boas-vindas, oferta, finale);
- no desktop, a mensagem aparece como uma nota de papel ao lado do boneco;
- em telas até 1200px ele aparece por ~3,6s a cada seção e some; no celular fica só o boneco, sem balão, para não cobrir o texto;
- respeita `prefers-reduced-motion` e fica oculto para leitores de tela (`aria-hidden`).

## Mobile

O mobile é a superfície principal (toque NFC). A página prioriza:

- Um único CTA no hero, “Ver o presente”; o agendamento fica no cupom e no sticky.
- Sem botões de instalar/compartilhar e sem a seção de atalhos salvos.
- Data e sessões na faixa de programa, logo abaixo.
- Faixa de programa em duas colunas.
- Alvos de toque de 44px nos links e CTA.
- Sticky de agendamento acessível e com `safe-area`.
- Retrato reduzido para encurtar o primeiro scroll.
- Fluxo enxuto: oferta → finale → rodapé. "O cuidado", a seção de atalhos e o card "Guarde esta página" foram removidos.

## Chaveiro

- **URL de produção:** `https://dracarolinamartins.com/q`
- **URL para gravar nas tags:** `https://dracarolinamartins.com/q?utm_source=nfc&t=[tag-id]`
  (cada chip recebe o próprio UID; ver “Medição sem cookies”).
- Funciona com ou sem barra no final; o `<base href="/q/">` resolve os assets nos dois casos.
- A UTM e o `t` são ignorados pelo gate: o cookie e a janela funcionam igual.
- Grave com NFC Tools (ou app equivalente com variáveis) depois que o domínio estiver no ar.
- Teste 3 tags em iPhone e Android antes de gravar o lote.

## Tutorial de uso (`/q/como-usar`)

O papel de 7 × 4 cm colado atrás da boca do Quebra-Nozes leva ao tutorial, não direto ao
presente. O fluxo fica: **NFC do chaveiro → `/q`** e **QR do papel → `/q/como-usar` → botão → `/q`**.

- Página: `como-usar.html`, servida em `/q/como-usar` pelo `.html` implícito do servidor.
- **Fora do gate**: abre antes da ativação, não grava cookie e não mostra o cupom.
- `noindex,nofollow` + `canonical` para a URL de produção. O servidor ainda responde
  `X-Robots-Tag: noindex, nofollow` em **todo** o host `staging.` (staging não é indexável).
- **Abas Android/iPhone** com o padrão ARIA de tabs, seleção pelo user agent e setas do
  teclado. Sem JavaScript, os dois blocos ficam visíveis e a CTA é um link comum.
- Ilustrações `assets/nfc-android.webp` e `assets/nfc-iphone.webp` (640 × 360, `lazy`).
- Solução de problemas em `<details>` (funciona sem JS): o botão **“Não deu certo?”**
  abre a lista e, no fim, o link **“Ver o presente”**. A CTA não fica exposta antes disso —
  quem sabe usar o chaveiro vai direto ao NFC.
- Impressão abre o bloco automaticamente (`beforeprint`), mostra os dois painéis e esconde o botão.
- QR do tutorial em `linktree/print/qr-tutorial/`: 30 mm, 33 módulos, correção Q, flocos de
  neve e medalhão. Testado em 20–30 mm, 150/300 dpi, desfoque e JPEG.

## Medição sem cookies (`/api/track` e `gift_open`)

A página envia três eventos anônimos por `navigator.sendBeacon`: `view_instructions`,
`click_cta` e `open_troubleshooting`. O servidor ainda registra `gift_open` na **primeira**
abertura do presente (quando grava o cookie), com a UTM da URL.

- Endpoint `POST /api/track` no `server.js`: aceita JSON até 4 KB, valida o evento e grava
  uma linha por evento em `linktree/data/events-AAAA-MM.jsonl` (fora do docroot, no `.gitignore`).
- Guarda só **evento, caminho, SO (`ios`/`android`/`other`) e UTM**. Sem cookie, sem IP e
  sem referrer — a nota “Esta página não coleta dados pessoais” continua válida.
- Em host estático (sem Node), o endpoint não existe e o beacon falha em silêncio; a
  página não quebra. O `gift_open` também só existe com Node.
- Requisições de bots/prévias (`facebookexternalhit`, `whatsapp`, `bot`, …) não entram no
  `gift_open`.

### Funil

| Origem | URL | Evento |
| --- | --- | --- |
| Chaveiro (NFC) | `/q?utm_source=nfc&t=[tag-id]` | `gift_open` com `utm_source=nfc` e `tag` |
| Ajuda / papel | CTA do tutorial → `/q?utm_source=ajuda&utm_medium=pagina&utm_campaign=…` | `gift_open` com `utm_source=ajuda` |
| Link digitado/compartilhado | `/q` sem UTM | `gift_open` sem UTM nem tag |

Assim dá para comparar quem ativou pelo chip com quem precisou do tutorial (`view_instructions`
e `click_cta`) e quem chegou por fora.

### URL para gravar nas tags (com tag-id)

O app de gravação aceita variáveis. Use **`tag-id`** (o UID do chip):

```
https://dracarolinamartins.com/q?utm_source=nfc&t=[tag-id]
```

- `tag-id` é único por chip e **intrínseco**: dá para reler qualquer tag depois e reconhecer
  qual é, sem depender de um mapa gerado na hora da gravação.
- O servidor normaliza o valor: aceita `04:A2:B3:…`, `04 A2 B3 …` ou `04A2B3…` e grava em
  maiúsculas, sem separadores (até 32 caracteres).
- Com UID de 7 bytes (NTAG213), a URL fica em ~64 caracteres — cabe folgado.
- **Não use** `Datetime`/`Date`/`Hour` (não são únicos por tag) nem `Generate a UUID` (não é
  relível do chip depois).
- **Não use** `tag name` se ele puder conter nome de pessoa: viraria dado pessoal na URL e
  no log.

O `gift_open` passa a gravar também `tag`, então dá para cruzar a lista de tags gravadas com
as que realmente abriram o presente.

## Janela de ativação (obrigatória)

O `/q` só abre o presente dentro de uma janela de datas. Quem entra depois precisa do
cookie gravado no evento; sem cookie, recebe a tela **“Ativação encerrada”** (arquivo
`locked.html`), com o WhatsApp da clínica para validar casos legítimos.

- Implementado em `linktree/server.js` (gate no servidor, não no navegador).
- Janela: variável `QN_ACTIVATION_END` (ISO-8601 com offset). Padrão:
  `2026-12-19T23:59:59-03:00`. Para estender, basta alterar a variável e reiniciar o app.
- Cookie: `qn2026_activated=1`, 60 dias, `HttpOnly`, `SameSite=Lax`, `Secure` em HTTPS.
  Sem dados pessoais — a nota “Esta página não coleta dados pessoais” continua válida.
- Resposta bloqueada: status `403`, header `X-QN-Locked: 1` e `Cache-Control: no-store`.
  O cupom não vai no HTML entregue.
- Teste os dois estados sem esperar a data:
  `?preview_state=locked&key=CHAVE` e `?preview_state=active&key=CHAVE`
  (`CHAVE` = variável `QN_PREVIEW_KEY`).
- Diagnóstico: `GET /__q-status?key=CHAVE` devolve `now`, `end`, `window`, `cookie`,
  `allowed` e `source`.
- **Sempre mantenha `QN_ACTIVATION_END` e `CONFIG.eventoFim` com o mesmo valor.**

## Deploy

O site é servido por um app Node sem dependências (`linktree/site/server.js`). A pasta
`linktree/site` é, ao mesmo tempo, o **docroot** e a **raiz do app** na Hostinger
(é onde o build roda e encontra o `package.json`). No hPanel → Node.js:

- **Diretório raiz do app:** `linktree/site`.
- **Arquivo de inicialização:** `server.js`.
- **Instalação:** `npm install` · **Build:** `npm run build` (só gera o `config.js`).
- **Variáveis:** `QN_ACTIVATION_END`, `QN_PREVIEW_KEY`, `SHEET_ID` (linktree) e, se quiser,
  `SHEET_LINKS`, `SHEET_CONFIG`, `RANGE_LINKS`, `RANGE_CONFIG`.
- Sem `SHEET_ID` na env, o build preserva o ID já versionado em
  `linktree/config.js` — nada de publicar a planilha vazia.
- O `.htaccess` desta pasta deixa de valer quando o Node atende: os headers de segurança,
  cache e as restrições (`README.md`, `.mjs`, `.tsx`, `q/originkit`, `server.js`,
  `package.json`, `node_modules`) estão replicados no `server.js`.

Localmente, da raiz do repositório:

```powershell
$env:QN_PREVIEW_KEY="teste"; npm start
# http://localhost:3000/q
```

O PWA (instalar na tela inicial) exige HTTPS. Em `localhost` o service worker também funciona.

## Analytics

Sem script de analytics por ora (o da Vercel foi removido para a Hostinger).
Os eventos locais continuam registrados em memória, mas não são enviados a nenhum serviço.
