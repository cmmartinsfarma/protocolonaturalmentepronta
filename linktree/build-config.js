// Gera o config.js a partir das variáveis de ambiente (ex.: Vercel/Hostinger).
// Sem SHEET_ID no ambiente, preserva o ID que já estiver no config.js versionado
// (evita publicar um build com a planilha vazia).
const fs = require('fs');
const path = require('path');

function existingConfigFile() {
  const candidates = [
    path.join(__dirname, 'config.js'),
    path.join(__dirname, 'site', 'linktree', 'config.js'),
  ];
  for (const file of candidates) {
    try {
      const raw = fs.readFileSync(file, 'utf8');
      const match = raw.match(/SHEET_ID:\s*"([^"]*)"/);
      if (match && match[1]) return match[1];
    } catch (_) { /* arquivo ainda não existe */ }
  }
  return '';
}

const SHEET_ID = process.env.SHEET_ID || existingConfigFile();
const SHEET_LINKS = process.env.SHEET_LINKS || 'Sheet1';
const SHEET_CONFIG = process.env.SHEET_CONFIG || 'Sheet2';
const RANGE_LINKS = process.env.RANGE_LINKS || 'A:F';
const RANGE_CONFIG = process.env.RANGE_CONFIG || 'A:B';

const content = `// Arquivo gerado automaticamente por build-config.js.
// Configure SHEET_ID na variável de ambiente da Vercel.
const CONFIG = {
    SHEET_ID: ${JSON.stringify(SHEET_ID)},
    SHEET_LINKS: ${JSON.stringify(SHEET_LINKS)},
    SHEET_CONFIG: ${JSON.stringify(SHEET_CONFIG)},
    RANGE_LINKS: ${JSON.stringify(RANGE_LINKS)},
    RANGE_CONFIG: ${JSON.stringify(RANGE_CONFIG)},
};
`;

fs.writeFileSync(path.join(__dirname, 'config.js'), content, 'utf8');

// O linktree antigo continua disponível em /linktree durante a transição.
const legacyDir = path.join(__dirname, 'site', 'linktree');
if (fs.existsSync(legacyDir)) {
  fs.writeFileSync(path.join(legacyDir, 'config.js'), content, 'utf8');
}

console.log('config.js gerado. SHEET_ID =', SHEET_ID || '(vazio — usando mock)');
