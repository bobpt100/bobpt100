<?php
declare(strict_types=1);

$page_title = 'The Only SEO Checklist You Need | Paradise Technologies';
$page_description = 'A complete, categorized SEO checklist covering SEO basics, keyword research, technical SEO, on-page and content, and off-page SEO — with the tools to complete each task.';
$body_class = 'seo-checklist-page';

require __DIR__ . '/includes/header.php';
?>

<style>
.cl-section .cl-grid{display:grid;grid-template-columns:2fr 1fr;gap:36px;align-items:start}
.cl-columns{display:grid;grid-template-columns:1fr 1fr;gap:0 34px;margin-top:18px}
.cl-list{list-style:none;margin:0;padding:0}
.cl-item label{display:flex;align-items:flex-start;gap:12px;padding:9px 0;border-bottom:1px solid var(--border);cursor:pointer;font-size:.98rem}
.cl-list .cl-item:last-child label{border-bottom:0}
.cl-item input[type=checkbox]{margin-top:3px;width:18px;height:18px;flex:none;accent-color:var(--cl-accent,var(--blue))}
.cl-tools{background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:26px;box-shadow:var(--shadow);height:100%}
.cl-badge{display:inline-block;background:var(--cl-accent,var(--blue));color:#fff;font-weight:800;font-size:.82rem;padding:8px 16px;border-radius:999px;margin-bottom:16px}
.cl-tools ul{list-style:none;margin:0;padding:0}
.cl-tools li{padding:7px 0;font-weight:700;color:var(--navy);border-bottom:1px solid #edf3f6}
.cl-tools li:last-child{border-bottom:0}
@media(max-width:900px){
  .cl-section .cl-grid{grid-template-columns:1fr}
  .cl-columns{grid-template-columns:1fr}
}
</style>

<section class="page-hero">
  <div class="container narrow centered">
    <span class="eyebrow">Marketing Resource</span>
    <h1>The Only SEO Checklist You Need</h1>
    <p>Five categories, one page: SEO basics, keyword research, technical SEO, on-page &amp; content, and off-page SEO — plus the tools to get each task done.</p>
  </div>
</section>

<main id="main-content">

  <!-- SEO Basics -->
  <section class="section cl-section">
    <div class="container">
      <div class="cl-grid" style="--cl-accent:var(--gold)">
        <div>
          <h2>SEO Basics</h2>
          <div class="cl-columns">
            <ul class="cl-list">
              <li class="cl-item"><label><input type="checkbox"><span>Set up GSC and Bing Webmaster tools</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Set up Google Analytics</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Install and configure an SEO plugin (WordPress)</span></label></li>
            </ul>
            <ul class="cl-list">
              <li class="cl-item"><label><input type="checkbox"><span>Generate and submit a sitemap</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Create a Robots.txt file</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Check Search Console for manual actions</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Make sure that your website is indexed</span></label></li>
            </ul>
          </div>
        </div>
        <aside class="cl-tools">
          <span class="cl-badge">SEO Basics Tools</span>
          <ul>
            <li>Google Search Console</li>
            <li>Google Analytics</li>
            <li>Bing Webmaster Tools</li>
            <li>Yoast</li>
            <li>Semrush Organic Research Tool</li>
          </ul>
        </aside>
      </div>
    </div>
  </section>

  <!-- Keyword Research -->
  <section class="section cl-section section-light">
    <div class="container">
      <div class="cl-grid" style="--cl-accent:var(--blue)">
        <div>
          <h2>Keyword Research</h2>
          <div class="cl-columns">
            <ul class="cl-list">
              <li class="cl-item"><label><input type="checkbox"><span>Identify your competitors</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Conduct a keyword gap analysis</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Find your main &lsquo;money&rsquo; keywords</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Find long-tail keyword variations</span></label></li>
            </ul>
            <ul class="cl-list">
              <li class="cl-item"><label><input type="checkbox"><span>Find question keywords</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Analyze the intent of pages that rank</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Create a keyword map</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Prioritize by search volume and keyword difficulty</span></label></li>
            </ul>
          </div>
        </div>
        <aside class="cl-tools">
          <span class="cl-badge">Keyword Research Tools</span>
          <ul>
            <li>Semrush Keyword Magic Tool</li>
            <li>Semrush Keyword Gap Tool</li>
            <li>Google Ads</li>
            <li>Semrush Topic Research</li>
            <li>People Also Ask</li>
            <li>Answer The Public</li>
          </ul>
        </aside>
      </div>
    </div>
  </section>

  <!-- Technical SEO -->
  <section class="section cl-section">
    <div class="container">
      <div class="cl-grid" style="--cl-accent:var(--aqua)">
        <div>
          <h2>Technical SEO</h2>
          <div class="cl-columns">
            <ul class="cl-list">
              <li class="cl-item"><label><input type="checkbox"><span>Leverage &ldquo;Inspect URL&rdquo; feature in GSC</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Ensure your website is mobile-friendly</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Check your site&rsquo;s loading speed</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Make sure you are using HTTPS</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Find and fix crawl errors</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Check the page depth</span></label></li>
            </ul>
            <ul class="cl-list">
              <li class="cl-item"><label><input type="checkbox"><span>Check for duplicate versions of your site</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Identify and fix broken links</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Use an SEO-friendly URL structure</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Find and fix orphaned pages</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Check canonical tags</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Add structured data</span></label></li>
            </ul>
          </div>
        </div>
        <aside class="cl-tools">
          <span class="cl-badge">Technical SEO Tools</span>
          <ul>
            <li>GSC and GA</li>
            <li>PageSpeed Insights</li>
            <li>Google&rsquo;s Mobile-Friendly test</li>
            <li>Semrush Site Audit</li>
            <li>Structured Data Markup Helper</li>
            <li>Merkle Schema Markup Generator</li>
          </ul>
        </aside>
      </div>
    </div>
  </section>

  <!-- On-Page and Content -->
  <section class="section cl-section section-light">
    <div class="container">
      <div class="cl-grid" style="--cl-accent:var(--cyan)">
        <div>
          <h2>On-Page and Content</h2>
          <div class="cl-columns">
            <ul class="cl-list">
              <li class="cl-item"><label><input type="checkbox"><span>Fix duplicate, missing, and truncated title tags</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Find and fix duplicate or missing meta descriptions</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Find and fix multiple H1 tags</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Improve title tags, meta descriptions, and page content</span></label></li>
            </ul>
            <ul class="cl-list">
              <li class="cl-item"><label><input type="checkbox"><span>Run a content audit and prune content</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Optimize images for SEO</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Organize topic clusters</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Find and fix keyword cannibalization</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Update outdated content</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Improve content readability</span></label></li>
            </ul>
          </div>
        </div>
        <aside class="cl-tools">
          <span class="cl-badge">On-Page and Content Tools</span>
          <ul>
            <li>Semrush Content Audit</li>
            <li>Semrush Topic Research</li>
            <li>SEO Writing Assistant</li>
            <li>On Page SEO Checker</li>
          </ul>
        </aside>
      </div>
    </div>
  </section>

  <!-- Off-Page SEO -->
  <section class="section cl-section">
    <div class="container">
      <div class="cl-grid" style="--cl-accent:var(--pink)">
        <div>
          <h2>Off-Page SEO</h2>
          <div class="cl-columns">
            <ul class="cl-list">
              <li class="cl-item"><label><input type="checkbox"><span>Analyze your competitor&rsquo;s link profile</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Conduct a link intersect analysis</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Target your competitors&rsquo; broken backlinks</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Leverage digital PR</span></label></li>
            </ul>
            <ul class="cl-list">
              <li class="cl-item"><label><input type="checkbox"><span>Implement the Skyscraper technique</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Turn unlinked mentions into links</span></label></li>
              <li class="cl-item"><label><input type="checkbox"><span>Set up and optimize Google Business Profile</span></label></li>
            </ul>
          </div>
        </div>
        <aside class="cl-tools">
          <span class="cl-badge">Off-Page SEO Tools</span>
          <ul>
            <li>Semrush Backlink Audit</li>
            <li>Semrush Backlink Analytics</li>
            <li>Semrush Backlink Gap</li>
            <li>Semrush Link Building Tool</li>
            <li>HARO</li>
            <li>Prowly</li>
            <li>Google Business Profile</li>
          </ul>
        </aside>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
