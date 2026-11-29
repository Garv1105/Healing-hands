// node scripts/wp-push.mjs --local [--dry-run | --restore]
// Writes the draft's copy into the LOCAL WordPress copy (http://localhost:8080) in one batched WP-CLI call, backing up
// every page it touches to .local/push-backup/ first. --restore puts them all back. There is no live mode yet:
// it comes in Task 10 and only runs when the user says it's launch time. Plan Task 3.
import { writeFileSync } from 'node:fs';
import { execFileSync } from 'node:child_process';
import { join } from 'node:path';
import { planPush } from './wp-content.mjs';

const args = process.argv.slice(2);
if (!args.includes('--local')) { console.error('Only --local is supported (the live site is never touched by this script yet).'); process.exit(2); }
const mode = args.includes('--restore') ? 'restore' : args.includes('--dry-run') ? 'dry' : 'push';
const plan = planPush();
const planFile = join('.local', 'push-plan.json');
writeFileSync(planFile, JSON.stringify(plan));
const facts = [...new Set(plan.filter((p) => p.force).flatMap((p) => p.facts))];
console.log(`${plan.length} pages in plan, ${plan.filter((p) => p.force).length} with new copy; unresolved facts: ${facts.join(', ') || 'none'}`);
const out = execFileSync('.local/php/php.exe', ['-c', '.local/php/php.ini', '.local/wp-cli.phar', '--path=.local/site', 'eval-file', 'scripts/wp/push.php', planFile, '.local/push-backup', mode],
  { encoding: 'utf8', maxBuffer: 64 << 20, stdio: ['ignore', 'pipe', 'ignore'] });
const json = out.split('\n').find((l) => l.startsWith('{"mode"'));
const r = JSON.parse(json);
console.log(mode, { updated: r.updatedCount ?? r.restored, skipped: r.skipped, missing: r.missing });
writeFileSync(join('.local', 'push-report.json'), JSON.stringify(r, null, 1));
