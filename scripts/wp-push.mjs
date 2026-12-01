// node scripts/wp-push.mjs --local [--dry-run | --restore]
// Writes the draft's copy into the LOCAL WordPress copy (http://localhost:8080) in one batched WP-CLI call, backing up
// every page it touches to .local/push-backup/ first. --restore puts them all back. --live --dry-run shows the
// launch-day plan without sending anything (live writes come only at launch). Plan Tasks 3 and 10.
import { writeFileSync } from 'node:fs';
import { execFileSync } from 'node:child_process';
import { join } from 'node:path';
import { planPush } from './wp-content.mjs';

const args = process.argv.slice(2);
if (args.includes('--live')) {
  // Launch rehearsal: shows exactly what launch day would change on hhphysio.com. No network calls, no writes.
  // The live write step (REST + Application Password, GET-and-backup before every POST) is added and reviewed with
  // the owner at launch time only (CLAUDE.md: never change the live site before the owner says it's launch time).
  if (!args.includes('--dry-run')) { console.error('--live only runs with --dry-run until launch day.'); process.exit(2); }
  const plan = planPush();
  const copy = plan.filter((p) => p.force);
  console.log(`Launch plan for hhphysio.com (dry run, nothing sent):
  ${copy.length} pages/posts with new copy (content, H1 meta _hh_h1, Yoast description${copy.some((p) => p.yoastTitle) ? ', some Yoast titles' : ''})
  ${copy.filter((p) => p.yoastTitle).map((p) => `    title change: ${p.path} -> "${p.yoastTitle}"`).join('\n')}
  + any page still built with WPBakery/SiteOrigin/the removed booking plugin (rebuilt from the verbatim scrape; decided per page on live)
  Unresolved [[FACT]] slots render as neutral text: ${[...new Set(copy.flatMap((p) => p.facts))].join(', ') || 'none'}`);
  process.exit(0);
}
if (!args.includes('--local')) { console.error('Use --local (or --live --dry-run).'); process.exit(2); }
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
console.log(mode, { updated: r.updatedCount ?? r.restored, skipped: r.skipped, missing: r.missing, created: r.created, retired: r.retired });
writeFileSync(join('.local', 'push-report.json'), JSON.stringify(r, null, 1));
