// Runs the demo shop on this computer: node start.mjs  →  http://127.0.0.1:9470
import { spawn } from 'node:child_process';
import { fileURLToPath } from 'node:url';
const at = (p) => fileURLToPath(new URL(p, import.meta.url));
const mount = (from, to) => ['--mount-dir', at(from), `/wordpress/wp-content/${to}`];
spawn(process.execPath, [at('./node_modules/@wp-playground/cli/wp-playground.js'), 'server', '--port', '9470', '--login',
  '--blueprint', at('./blueprint.local.json'),
  ...mount('./plugin/scent-timeline', 'plugins/scent-timeline'), ...mount('./theme/ojo', 'themes/ojo'), ...mount('./demo', 'ojo-demo'),
], { stdio: 'inherit' });
