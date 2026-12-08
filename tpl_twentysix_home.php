<?php
/*
    Template Name: 2026 Home Template
*/
?>
<?php get_header(); ?>

<?php
if ( ! function_exists( 'vq_mountain_row' ) ) {
    function vq_mountain_row( $cells, $seedA, $seedB, $minH, $maxH, $scale, $bottom_px, $opacity, $gradient ) {
        $heights = [];
        $h       = (int) floor( ( $minH + $maxH ) / 2 );
        for ( $i = 0; $i < $cells; $i++ ) {
            $h += (int) round( ( sin( $i * $seedA ) + cos( $i * $seedB ) ) * 1.2 );
            $h  = max( $minH, min( $maxH, $h ) );
            $heights[] = $h;
        }
        echo '<div style="position:absolute;left:0;right:0;bottom:' . $bottom_px . 'px;height:100%;display:flex;align-items:flex-end;opacity:' . $opacity . ';pointer-events:none;">';
        foreach ( $heights as $hh ) {
            echo '<div style="flex:1;height:' . ( $hh * $scale ) . '%;background:' . esc_attr( $gradient ) . '"></div>';
        }
        echo '</div>';
    }
}

if ( ! function_exists( 'vq_hill_y' ) ) {
    /* Smooth rolling-hill ridge height at x (sum of two sines). */
    function vq_hill_y( $x, $l ) {
        return $l[1] + $l[2] * sin( $x * $l[3] + $l[4] ) + $l[5] * sin( $x * $l[6] + $l[7] );
    }
    function vq_n( $v ) { return number_format( $v, 1, '.', '' ); }
    /* Foreground: layered purple hills topped with grass blades and wildflowers. */
    function vq_hills_svg() {
        $W = 1440; $H = 210;
        $layers = [
            // fill, base y, amp1, freq1, phase1, amp2, freq2, phase2
            [ '#4A2480',  70, 20, 0.0042, 0.4, 10, 0.011, 1.3 ],
            [ '#301561', 118, 15, 0.0055, 2.0,  8, 0.014, 0.2 ],
            [ '#1A0A38', 162, 10, 0.0060, 4.0,  6, 0.017, 2.2 ],
        ];
        $flower_cols = [ '#FF2D95', '#FFE14D', '#2AD4FF', '#FF8A3D' ];
        echo '<svg viewBox="0 0 ' . $W . ' ' . $H . '" preserveAspectRatio="xMidYMax slice" aria-hidden="true" focusable="false">';
        foreach ( $layers as $li => $l ) {
            $pts = 'M0,' . $H;
            for ( $x = 0; $x <= $W; $x += 12 ) { $pts .= ' L' . $x . ',' . vq_n( vq_hill_y( $x, $l ) ); }
            $pts .= ' L' . $W . ',' . $H . ' Z';
            echo '<path d="' . $pts . '" fill="' . $l[0] . '"/>';
            if ( $li === 0 ) { continue; }
            $blades = ''; $stems = ''; $heads = '';
            $i = 0;
            for ( $x = 4 + $li * 3; $x < $W; $x += 8 + ( ( $i * 7 ) % 7 ) ) {
                $i++;
                $y    = vq_hill_y( $x, $l );
                $h    = 11 + ( ( $i * 13 ) % 17 ) + $li * 4;
                $lean = ( ( $i * 5 ) % 7 - 3 ) * 2;
                $blades .= 'M' . vq_n( $x - 2.2 ) . ',' . vq_n( $y + 2 ) . ' Q' . vq_n( $x + $lean * .4 ) . ',' . vq_n( $y - $h * .6 ) . ' ' . vq_n( $x + $lean ) . ',' . vq_n( $y - $h )
                         . ' Q' . vq_n( $x + $lean * .4 + 2 ) . ',' . vq_n( $y - $h * .5 ) . ' ' . vq_n( $x + 2.4 ) . ',' . vq_n( $y + 2 ) . 'Z';
                if ( $li === 2 && $i % 4 === 0 ) {
                    $fh   = 24 + ( ( $i * 11 ) % 20 );
                    $fx   = $x + $lean;
                    $stems .= 'M' . vq_n( $x ) . ',' . vq_n( $y + 2 ) . ' Q' . vq_n( $x + $lean * .3 ) . ',' . vq_n( $y - $fh * .5 ) . ' ' . vq_n( $fx ) . ',' . vq_n( $y - $fh );
                    $c = $flower_cols[ intdiv( $i, 4 ) % 4 ];
                    $heads .= '<circle cx="' . vq_n( $fx ) . '" cy="' . vq_n( $y - $fh ) . '" r="9" fill="' . $c . '" opacity=".30"/>'
                            . '<circle cx="' . vq_n( $fx ) . '" cy="' . vq_n( $y - $fh ) . '" r="4.4" fill="' . $c . '"/>';
                }
            }
            echo '<path d="' . $blades . '" fill="' . $l[0] . '"/>';
            if ( $stems ) { echo '<path d="' . $stems . '" fill="none" stroke="' . $l[0] . '" stroke-width="1.8"/>' . $heads; }
        }
        echo '</svg>';
    }
    /* Reusable palm-tree silhouette (<symbol>), placed with <use>. */
    function vq_palm_symbol() {
        echo '<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs>'
           . '<path id="vq-frond" d="M0,0 C22,-26 66,-34 112,-4 C70,-18 30,-12 0,5 Z"/>'
           . '<symbol id="vq-palm" viewBox="0 0 260 460">'
           . '<g fill="#150829">'
           . '<path d="M54,460 C76,350 104,240 122,142 L134,144 C116,244 90,352 76,460 Z"/>';
        $fronds = [ [ -172, 1.0 ], [ -140, 1.05 ], [ -108, .95 ], [ -76, .9 ], [ -44, 1.05 ], [ -12, 1.0 ], [ 22, .9 ], [ 156, .9 ], [ 118, .75 ] ];
        foreach ( $fronds as $f ) {
            echo '<use href="#vq-frond" transform="translate(128,143) rotate(' . $f[0] . ') scale(' . $f[1] . ')"/>';
        }
        echo '</g></symbol></defs></svg>';
    }
    function vq_palm( $cls ) {
        echo '<svg class="vq-palm ' . esc_attr( $cls ) . '" viewBox="0 0 260 460" preserveAspectRatio="xMinYMax meet" aria-hidden="true" focusable="false"><use href="#vq-palm"/></svg>';
    }
    /* Far mountains: back / mid / dark ridges, neon-pink edge line, horizon haze. */
    function vq_far_mountains_svg() {
        $back = '0,120 90,70 170,125 260,40 360,120 430,80 520,165 600,208 840,208 920,155 1010,70 1100,130 1190,30 1290,110 1370,60 1440,100';
        $mid  = '0,170 70,130 150,175 240,110 330,170 420,140 500,205 940,205 1030,140 1120,180 1220,100 1310,165 1380,130 1440,160';
        $dark = '0,205 60,185 140,210 220,175 300,208 380,190 460,225 980,225 1060,190 1140,210 1230,178 1320,208 1390,192 1440,205';
        echo '<svg viewBox="0 0 1440 230" preserveAspectRatio="none" aria-hidden="true" focusable="false">'
           . '<defs><linearGradient id="vq-haze" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FF8A3D" stop-opacity="0"/><stop offset="1" stop-color="#FF8A3D" stop-opacity=".6"/></linearGradient></defs>'
           . '<polygon points="' . $back . ' 1440,230 0,230" fill="#5A2A8C"/>'
           . '<polyline class="vq-mtn-edge" points="' . $back . '" fill="none" stroke="#FF2D95" stroke-width="2" vector-effect="non-scaling-stroke"/>'
           . '<polygon points="' . $mid . ' 1440,230 0,230" fill="#3B1D6B"/>'
           . '<polyline class="vq-mtn-edge" points="' . $mid . '" fill="none" stroke="#FF2D95" stroke-width="1.5" stroke-opacity=".7" vector-effect="non-scaling-stroke"/>'
           . '<polygon points="' . $dark . ' 1440,230 0,230" fill="#24113F"/>'
           . '<rect x="0" y="120" width="1440" height="110" fill="url(#vq-haze)"/>'
           . '</svg>';
    }
}
?>

<div id="vq-home">

<?php /* ---------- Homepage: service-tile links + per-section CTA rows ---------- */ ?>
<style>
  .vq-svc .vq-svc-link,
  .vq-svc--featured .vq-svc-link {
    display: inline-block;
    margin-top: 18px;
    font-size: 9px;
    padding: 10px 16px;
  }
  .vq-svc--featured .vq-svc-link { margin-top: 22px; }
  .vq-section-cta {
    display: flex;
    gap: 14px;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 44px;
  }
</style>

  <!-- ===================== HERO ===================== -->
  <section class="vq-hero">

    <div class="vq-hero-aurora"></div>
    <div class="vq-hero-scanlines"></div>

    <!-- Retro Sun -->
    <div class="vq-sun-wrap">
      <div class="vq-sun-orb">
      </div>
      <div class="vq-sun-glow"></div>
    </div>

    <canvas id="vq-starfield" class="vq-starfield"></canvas>

    <!-- Perspective Grid Floor -->
    <div class="vq-grid-wrap">
      <div class="vq-grid-floor"></div>
      <div class="vq-grid-floor-fade"></div>
    </div>

    <!-- Far mountains on the horizon -->
    <div class="vq-mtn-far"><?php vq_far_mountains_svg(); ?></div>

    <!-- Foreground: rolling hills with grass + flowers, palms on both edges -->
    <div class="vq-horizon-wrap"><?php vq_hills_svg(); ?></div>
    <?php vq_palm_symbol(); ?>
    <?php vq_palm( 'vq-palm--l1' ); vq_palm( 'vq-palm--l2' ); vq_palm( 'vq-palm--r1' ); vq_palm( 'vq-palm--r2' ); ?>

    <canvas id="vq-particles" class="vq-particles"></canvas>
    <div class="vq-hero-vignette"></div>

    <div class="vq-hero-inner">

      <div class="vq-hero-tag">
        <span class="vq-blink" style="color:var(--vq-quinary)">■</span>
        <span class="vq-font-mono" style="font-size:11px;letter-spacing:.15em;text-transform:uppercase;color:var(--vq-ink-dim)">Vq-OS v4.0 &nbsp;·&nbsp; Atlanta, GA</span>
      </div>

      <h1 class="vq-hero-title">
        <span class="vq-hero-brand">VISIONQUEST</span>
        <span class="vq-hero-main-text" id="vq-line1"><span class="vq-blink" id="vq-cur1" style="color:var(--vq-quinary)">▌</span></span>
      </h1>

      <p class="vq-hero-sub" id="vq-line2-wrap">
        <span id="vq-line2"></span><span class="vq-blink" id="vq-cur2" style="color:var(--vq-quarternary);display:none">▌</span>
      </p>

      <div class="vq-hero-ctas">
        <a href="/get-started" class="vq-btn vq-btn--primary">&#9658; Get Started</a>
        <a href="/contact" class="vq-btn">Contact Us</a>
      </div>

      <span class="vq-hud-corner vq-hud-tl">&#9484;</span>
      <span class="vq-hud-corner vq-hud-tr">&#9488;</span>
    </div>

    <div class="vq-hero-fade"></div>
  </section>

  <!-- ===================== CREDIBILITY STRIP ===================== -->
  <section class="vq-strip">
    <div class="vq-strip-inner">
      <span class="vq-strip-label">Shipping for</span>
      <?php
      $strip_items = [ 'STARTUPS', 'SMBs', 'ENTERPRISE', 'ENTREPRENEURS', 'ATL-LOCAL' ];
      foreach ( $strip_items as $idx => $item ) {
          echo '<span class="vq-strip-item">' . esc_html( $item ) . '</span>';
          if ( $idx < count( $strip_items ) - 1 ) echo '<span class="vq-strip-dot">&#9670;</span>';
      }
      ?>
    </div>
  </section>

  <!-- ===================== SERVICES ===================== -->
  <section id="services" class="vq-section">
    <div class="vq-section-inner">
      <div class="vq-section-head wow fadeInUp">
        <div class="vq-kicker"><span style="color:var(--vq-quinary)">&#9656;</span> [01] &mdash; What We Build</div>
        <h2 class="vq-h2">Full-stack capability. Boutique attention.</h2>
        <p class="vq-sub">Six disciplines, one team. We scope, design, build, and ship.</p>
      </div>

      <div class="vq-services-grid">

        <!-- Agentic AI — featured, spans 2 columns -->
        <div class="vq-svc vq-svc--featured wow zoomIn">
          <div class="vq-svc-inner vq-svc-inner--featured">
            <div class="vq-svc-blob-1"></div>
            <div class="vq-svc-blob-2"></div>
            <div class="vq-svc-top">
              <span class="vq-font-pixel" style="font-size:10px;color:var(--vq-quinary);letter-spacing:.1em">01</span>
              <span class="vq-svc-badge">&#9733; NEW</span>
            </div>
            <h3 class="vq-svc-name vq-svc-name--featured">Agentic AI</h3>
            <p class="vq-svc-desc vq-svc-desc--featured">Autonomous AI agents that research, decide, and take action inside your tools. We design the workflow, pick the models, ship the guardrails.</p>
            <div class="vq-svc-tags">
              <!-- <span class="vq-tag vq-tag--featured">LangGraph</span> -->
              <span class="vq-tag vq-tag--featured">Claude</span>
              <span class="vq-tag vq-tag--featured">OpenAI</span>
              <!-- <span class="vq-tag vq-tag--featured">RAG</span> -->
            </div>
            <a href="#ai" class="vq-btn vq-svc-link">Learn more &#8594;</a>
          </div>
        </div>

        <?php
        $services = [
            [ '02', 'Web Development',    'Marketing sites, landing pages, and content platforms that feel fast and look sharp on every device.',                             [ 'Next.js', 'WordPress', 'Headless CMS' ], 'var(--vq-quarternary)', '/web-development/' ],
            [ '03', 'Design',             'Brand identity, UI, and UX. Wireframes to polished, on-brand interfaces your customers actually enjoy using.',                      [ 'Figma', 'Branding', 'UI/UX' ],           'var(--vq-quinary)',     '/design/'          ],
            [ '04', 'Web Applications',   'Dashboards, portals, and SaaS products — real-time data, auth, payments, the works.',                                             [ 'React', 'Node', 'Postgres' ],            'var(--vq-tertiary)',    '/services/'        ],
            [ '05', 'E-Commerce',         'Stores that convert. Woocommerce, custom carts, subscriptions, and inventory that actually syncs.',                                   [ 'Woocommerce', 'Stripe', 'Custom' ],          'var(--vq-secondary)',   '/services/'        ],
            [ '06', 'Software Development','Custom internal tools, integrations, and APIs built to your workflow — not shoehorned into someone else\'s.',                    [ 'Typescript', 'Next.js', 'REST APIs' ],         'var(--vq-tertiary)',    '/services/'        ],
            [ '07', 'Digital Marketing',  'SEO, Google Business Profile management, and social media management — all in one. Get found, earn reviews, and stay top-of-feed.',   [ 'SEO', 'Google Business', 'Social Media' ],   'var(--vq-quarternary)', '/seo/'             ],
            [ '08', 'DevOps &amp; Cloud', 'CI/CD, infrastructure-as-code, observability. Ship on Friday without breaking a sweat.',                                         [ 'AWS', 'Docker', 'Terraform' ],           'var(--vq-primary)',     '/services/'        ],
        ];
        $si = 0;
        foreach ( $services as [ $id, $name, $desc, $tags, $color, $url ] ) {
            $delay = number_format( 0.1 + $si * 0.1, 1 ) . 's';
            echo '<div class="vq-svc wow fadeInUp" data-wow-delay="' . $delay . '" style="--svc-color:' . $color . '">';
            echo '  <div class="vq-svc-inner">';
            foreach ( [ 'tl', 'tr', 'bl', 'br' ] as $pos ) {
                echo '<div class="vq-svc-corner vq-svc-corner--' . $pos . '" style="background:' . $color . '"></div>';
            }
            echo '  <div class="vq-svc-top"><span class="vq-font-pixel" style="font-size:10px;color:' . $color . ';letter-spacing:.1em">' . $id . '</span></div>';
            echo '  <h3 class="vq-svc-name">' . $name . '</h3>';
            echo '  <p class="vq-svc-desc">' . $desc . '</p>';
            echo '  <div class="vq-svc-tags">';
            foreach ( $tags as $tag ) echo '<span class="vq-tag">' . esc_html( $tag ) . '</span>';
            echo '  </div>';
            echo '  <a href="' . esc_url( home_url( $url ) ) . '" class="vq-btn vq-svc-link">Learn more &#8594;</a>';
            echo '  </div>';
            echo '</div>';
            $si++;
        }
        ?>

        <!-- Something else CTA -->
        <div class="vq-svc-cta">
          <div class="vq-font-pixel" style="font-size:10px;color:var(--vq-quinary);margin-bottom:16px">?</div>
          <h3 style="margin:0 0 12px;font-size:22px;font-weight:600;color:var(--vq-ink)">Something else?</h3>
          <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:var(--vq-ink-dim)">If it runs on a server or a screen, we've probably built one. Tell us what you need.</p>
          <a href="#contact" class="vq-btn" style="font-size:9px;padding:12px 18px">Ask Us &#9656;</a>
        </div>

      </div>

      <div class="vq-section-cta wow fadeInUp">
        <a href="/get-started" class="vq-btn vq-btn--primary">&#9658; Get Started</a>
        <a href="/contact" class="vq-btn">Contact Us</a>
      </div>
    </div>
  </section>

  <!-- ===================== AI EVANGELIST ===================== -->
  <section id="ai" class="vq-ai-wrap">
    <div class="vq-ai-glow-1"></div>
    <div class="vq-ai-glow-2"></div>
    <div class="vq-ai-inner">
      <div class="vq-ai-grid">

        <!-- Left: copy -->
        <div class="wow fadeInLeft">
          <div class="vq-ai-badge">
            <span class="vq-blink" style="color:var(--vq-quinary)">&#9679;</span>
            <span>AI EVANGELIST &middot; ATLANTA</span>
          </div>
          <h2 class="vq-ai-title">
            We don&#8217;t just <span class="vq-grad-1">build with AI</span>.<br>
            We help you <span class="vq-grad-2">understand and implement it.</span>
          </h2>
          <p class="vq-ai-sub">
            Visionquest is an <strong style="color:var(--vq-quinary)">AI-implementation studio</strong>. We design, build, and champion agentic systems — autonomous workflows that plan, act, and learn inside your tools. From PoC to production, with guardrails, evals, and a human still in the loop.
          </p>
          <div class="vq-ai-pillars">
            <?php
            $pillars = [
                [ '01', 'Strategy',   'Identify where agents win. Roadmap, model selection, buy-vs-build.' ],
                [ '02', 'Build',      'Agents, tool use, evals, observability. Ship something real in weeks.' ],
                [ '03', 'Enablement', 'Training, playbooks, and internal champions. Your team owns it after.' ],
            ];
            foreach ( $pillars as [ $n, $t, $d ] ) {
                echo '<div class="vq-ai-pillar">';
                echo '  <div class="vq-font-pixel" style="font-size:10px;color:var(--vq-quinary);letter-spacing:.1em">' . $n . '</div>';
                echo '  <div style="font-size:17px;font-weight:600;margin:10px 0 6px;color:var(--vq-ink)">' . $t . '</div>';
                echo '  <div style="font-size:13px;color:var(--vq-ink-dim);line-height:1.6">' . $d . '</div>';
                echo '</div>';
            }
            ?>
          </div>
          <div style="display:flex;gap:12px;margin-top:32px;flex-wrap:wrap">
            <a href="/contact" class="vq-btn vq-btn--primary">&#9658; Book an AI Strategy Call</a>
            <a href="/get-started" class="vq-btn">Get Started</a>
          </div>
        </div>

        <!-- Right: live agent mesh terminal -->
        <div class="vq-ai-panel wow fadeInRight">
          <div class="vq-ai-panel-head">
            <div style="display:flex;gap:6px;align-items:center">
              <span style="width:10px;height:10px;background:#ff5f56;display:inline-block"></span>
              <span style="width:10px;height:10px;background:#ffbd2e;display:inline-block"></span>
              <span style="width:10px;height:10px;background:var(--vq-quinary);display:inline-block"></span>
            </div>
            <span class="vq-font-mono" style="font-size:12px;color:var(--vq-ink-dim);margin-left:8px">vq-agent-mesh &middot; live</span>
            <span style="flex:1"></span>
            <span class="vq-blink vq-font-mono" style="font-size:11px;color:var(--vq-quinary)">&#9679; RUNNING</span>
          </div>
          <div class="vq-ai-panel-body">
            <div style="color:var(--vq-ink-faint);margin-bottom:10px">$ vq agent run --goal="ship-the-feature"</div>
            <div style="color:var(--vq-quarternary);margin-bottom:16px">&rarr; orchestrating 4 agents...</div>
            <div id="vq-agents">
              <div class="vq-agent-row" data-color="var(--vq-quinary)">
                <span class="vq-agent-arrow">&#8226;</span>
                <span class="vq-agent-name">research_agent</span>
                <span class="vq-agent-status">scanning sources</span>
                <span class="vq-agent-state">[IDLE]</span>
              </div>
              <div class="vq-agent-row" data-color="var(--vq-quarternary)">
                <span class="vq-agent-arrow">&#8226;</span>
                <span class="vq-agent-name">planner_agent</span>
                <span class="vq-agent-status">decomposing goal</span>
                <span class="vq-agent-state">[IDLE]</span>
              </div>
              <div class="vq-agent-row" data-color="var(--vq-tertiary)">
                <span class="vq-agent-arrow">&#8226;</span>
                <span class="vq-agent-name">coder_agent</span>
                <span class="vq-agent-status">writing tests</span>
                <span class="vq-agent-state">[IDLE]</span>
              </div>
              <div class="vq-agent-row" data-color="var(--vq-secondary)">
                <span class="vq-agent-arrow">&#8226;</span>
                <span class="vq-agent-name">reviewer_agent</span>
                <span class="vq-agent-status">verifying output</span>
                <span class="vq-agent-state">[IDLE]</span>
              </div>
            </div>
            <div class="vq-ai-panel-bar">
              <div id="vq-agent-bar" class="vq-ai-panel-bar-fill"></div>
            </div>
            <div style="color:var(--vq-quinary);margin-top:8px">$ <span class="vq-blink">&#9612;</span></div>
          </div>
          <div class="vq-ai-panel-foot">
            <span>MODEL: claude-sonnet-4</span>
            <span>TOOLS: 12</span>
            <span>TOKENS: 48.2k</span>
            <span style="color:var(--vq-quinary)">&#9650; EVAL 97%</span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ===================== PROCESS ===================== -->
  <section id="process" class="vq-section vq-section--dark-grad">
    <div class="vq-section-inner">
      <div class="vq-section-head wow fadeInUp">
        <div class="vq-kicker"><span style="color:var(--vq-quinary)">&#9656;</span> [02] &mdash; Our Process</div>
        <h2 class="vq-h2">Four stages. No surprises.</h2>
        <p class="vq-sub">The same rhythm for a $10k landing page and a $500k platform. It just scales.</p>
      </div>
      <div class="vq-process-grid">
        <?php
        $process_steps = [
            [ '01', 'Discover', 'Kickoff, goals, scope. We map what success looks like before a line of code.',  25  ],
            [ '02', 'Design',   'Wireframes &rarr; prototypes &rarr; hi-fi. You see and click it before we build it.', 50 ],
            [ '03', 'Build',    'Sprints with weekly demos. Staging access from day one.',                        75  ],
            [ '04', 'Launch',   'QA, monitoring, handoff docs. We stick around.',                                100  ],
        ];
        $pi = 0;
        foreach ( $process_steps as [ $n, $t, $d, $pct ] ) {
            $pdelay = number_format( $pi * 0.15, 2 ) . 's';
            echo '<div class="vq-process-step wow fadeInUp" data-wow-delay="' . $pdelay . '">';
            echo '  <div class="vq-process-num">' . $n . '</div>';
            echo '  <div class="vq-process-bar"><div class="vq-process-fill" style="width:' . $pct . '%"></div></div>';
            echo '  <h3 class="vq-process-title">' . $t . '</h3>';
            echo '  <p class="vq-process-desc">' . $d . '</p>';
            echo '</div>';
            $pi++;
        }
        ?>
      </div>

      <div class="vq-section-cta wow fadeInUp">
        <a href="/get-started" class="vq-btn vq-btn--primary">&#9658; Get Started</a>
        <a href="/contact" class="vq-btn">Contact Us</a>
      </div>
    </div>
  </section>

  <!-- ===================== WORK ===================== -->
  <section id="work" class="vq-section">
    <div class="vq-section-inner">
      <div class="vq-section-head wow fadeInUp">
        <div class="vq-kicker"><span style="color:var(--vq-quinary)">&#9656;</span> [03] &mdash; Recent Work</div>
        <h2 class="vq-h2">Our work</h2>
        <p class="vq-sub">A slice of what we've shipped for clients across the Southeast and beyond.</p>
      </div>
      <div class="vq-work-grid">
        <?php
        $vq_accent_colors = [
            'var(--vq-secondary)',
            'var(--vq-quarternary)',
            'var(--vq-tertiary)',
            'var(--vq-quinary)',
            'var(--vq-secondary)',
            'var(--vq-quarternary)',
        ];

        // Match the portfolio page ordering: newest first by date.
        $portfolio_query = new WP_Query( [
            'post_type'      => 'portfolio',
            'posts_per_page' => 6,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ] );

        $wi = 0;
        while ( $portfolio_query->have_posts() ) :
            $portfolio_query->the_post();
            $color = $vq_accent_colors[ $wi % count( $vq_accent_colors ) ];

            // Category label: try portcats first, fall back to standard category
            $terms = get_the_terms( get_the_ID(), 'portcats' );
            if ( ! $terms || is_wp_error( $terms ) ) {
                $terms = get_the_terms( get_the_ID(), 'category' );
            }
            $cat_label = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';

            $thumb_url = get_the_post_thumbnail_url( get_the_ID(), 'medium_large' );
            $num_str   = str_pad( $wi + 1, 2, '0', STR_PAD_LEFT );
            $wdelay    = number_format( $wi * 0.1, 1 ) . 's';
        ?>
        <a href="<?php the_permalink(); ?>" class="vq-work-card wow fadeInUp" data-wow-delay="<?php echo $wdelay; ?>">
          <div class="vq-work-img<?php echo $thumb_url ? ' vq-work-img--photo' : ' ph'; ?>">
            <?php if ( $thumb_url ) : ?>
              <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
            <?php else : ?>
              <span><?php echo esc_html( strtoupper( str_replace( ' ', '_', get_the_title() ) ) ); ?>.png</span>
            <?php endif; ?>
            <span class="vq-work-num" style="color:<?php echo $color; ?>">&#9679; <?php echo $num_str; ?></span>
          </div>
          <div class="vq-work-meta">
            <div>
              <?php if ( $cat_label ) : ?>
                <div class="vq-font-mono vq-work-cat" style="color:<?php echo $color; ?>"><?php echo esc_html( $cat_label ); ?></div>
              <?php endif; ?>
              <div class="vq-work-title"><?php the_title(); ?></div>
            </div>
            <div class="vq-work-arrow">&#8594;</div>
          </div>
        </a>
        <?php
            $wi++;
        endwhile;
        wp_reset_postdata();
        ?>
      </div>
      <div class="vq-work-footer vq-section-cta">
        <a href="/resume" class="vq-btn">View R&eacute;sum&eacute;</a>
        <a href="/get-started" class="vq-btn vq-btn--primary">&#9658; Get Started</a>
        <a href="<?php echo esc_url( get_post_type_archive_link( 'portfolio' ) ?: home_url( '/portfolio' ) ); ?>" class="vq-btn">View All Work &#8594;</a>
      </div>
    </div>
  </section>

  <!-- ===================== PEGASUS FEATURED PRODUCT ===================== -->
  <section id="pegasus" class="vq-section">
    <div class="vq-section-inner">
      <div class="vq-pegasus-card">
        <div class="vq-pegasus-left wow fadeInLeft">
          <div class="vq-font-pixel" style="font-size:10px;color:var(--vq-quinary);letter-spacing:.12em;margin-bottom:16px">&#9733; FEATURED PRODUCT</div>
          <h2 style="font-size:52px;margin:0 0 16px;font-weight:700;letter-spacing:-0.02em;color:var(--vq-ink)">Pegasus Theme</h2>
          <p style="font-size:16px;color:var(--vq-ink-dim);line-height:1.6;margin:0 0 24px;max-width:480px">The WordPress + Bootstrap 5 theme we built and open-sourced. Hundreds of sites run on it. Suite of plugins, active community, free forever.</p>
          <div style="display:flex;gap:12px;flex-wrap:wrap">
            <a href="https://pegasustheme.com" class="vq-btn vq-btn--primary" style="font-size:9px" target="_blank" rel="noopener">&#9658; Visit Site</a>
            <a href="https://pegasustheme.com/docs" class="vq-btn" style="font-size:9px" target="_blank" rel="noopener">Docs</a>
            <a href="/contact" class="vq-btn" style="font-size:9px">Contact Us</a>
          </div>
        </div>
        <div class="vq-pegasus-right wow fadeInRight">
          <div class="ph vq-pegasus-img"><img src="https://visionquestdevelopment.com/wp-content/uploads/2025/06/pegasus.png" alt="Pegasus Horse"></div>
          <div class="vq-pegasus-stats">
            <div>
              <div class="vq-font-pixel" style="font-size:14px;color:var(--vq-quinary)">50+</div>
              <div class="vq-font-mono" style="font-size:10px;color:var(--vq-ink-dim);text-transform:uppercase;letter-spacing:.1em;margin-top:4px">sites</div>
            </div>
            <div>
              <div class="vq-font-pixel" style="font-size:14px;color:var(--vq-quinary)">21+</div>
              <div class="vq-font-mono" style="font-size:10px;color:var(--vq-ink-dim);text-transform:uppercase;letter-spacing:.1em;margin-top:4px">plugins</div>
            </div>
            <div>
              <div class="vq-font-pixel" style="font-size:14px;color:var(--vq-quinary)">5&#9733;</div>
              <div class="vq-font-mono" style="font-size:10px;color:var(--vq-ink-dim);text-transform:uppercase;letter-spacing:.1em;margin-top:4px">rated</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===================== CTA / CONTACT ===================== -->
  <section id="contact" class="vq-cta-wrap">
    <div class="vq-cta-inner wow fadeInUp">
      <div class="vq-font-pixel" style="font-size:12px;color:var(--vq-quinary);letter-spacing:.1em;margin-bottom:24px">&#9658; PRESS START</div>
      <h2 class="vq-cta-title">
        Ready to start<br>
        <span class="vq-grad-3">your quest?</span>
      </h2>
      <p style="font-size:17px;color:var(--vq-ink-dim);max-width:560px;margin:0 auto 36px;line-height:1.6">
        Book a 30-minute discovery call. We'll walk through your goals, give you a realistic scope, and you decide where to go from there.
      </p>
      <div class="vq-start-steps">
        <div class="vq-start-step wow fadeInUp" data-wow-delay="0.1s">
          <div class="vq-font-pixel" style="font-size:11px;color:var(--vq-quinary)">01</div>
          <div style="font-size:15px;font-weight:600;margin-top:10px;color:var(--vq-ink)">Tell us your idea</div>
          <div style="font-size:13px;color:var(--vq-ink-dim);margin-top:4px">Quick form or a 30-min call.</div>
        </div>
        <div class="vq-start-step wow fadeInUp" data-wow-delay="0.2s">
          <div class="vq-font-pixel" style="font-size:11px;color:var(--vq-quinary)">02</div>
          <div style="font-size:15px;font-weight:600;margin-top:10px;color:var(--vq-ink)">Get a plan + quote</div>
          <div style="font-size:13px;color:var(--vq-ink-dim);margin-top:4px">Within 3 business days.</div>
        </div>
        <div class="vq-start-step wow fadeInUp" data-wow-delay="0.3s">
          <div class="vq-font-pixel" style="font-size:11px;color:var(--vq-quinary)">03</div>
          <div style="font-size:15px;font-weight:600;margin-top:10px;color:var(--vq-ink)">We build &amp; ship</div>
          <div style="font-size:13px;color:var(--vq-ink-dim);margin-top:4px">Weekly demos, staging access.</div>
        </div>
      </div>
      <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;margin-top:36px">
        <a href="/get-started" class="vq-btn vq-btn--primary">&#9658; Get started</a>
        <a href="/contact" class="vq-btn">Contact us</a>
        <a href="/resume" class="vq-btn">R&eacute;sum&eacute;</a>
      </div>
    </div>
  </section>

</div><!-- #vq-home -->

<?php /* ---------- Section dot-nav (homepage only) ---------- */ ?>
<style>
  #vq-dotnav {
    position: fixed;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 40;
    margin: 0;
    padding: 0;
  }
  #vq-dotnav ul {
    list-style: none;
    margin: 0;
    padding: 0;
  }
  #vq-dotnav li {
    display: block;
    margin: 0 0 10px;
  }
  #vq-dotnav li:last-child {
    margin-bottom: 0;
  }
  #vq-dotnav a.nav-link {
    display: block;
    width: 14px;
    height: 14px;
    padding: 0;
    border-radius: 50%;
    border: 2px solid rgba(43, 182, 115, .55); /* --vq-quarternary @ 55% */
    background: transparent;
    overflow: hidden;
    text-indent: -999%;
    transition: background .2s ease, box-shadow .2s ease, border-color .2s ease, transform .2s ease;
  }
  #vq-dotnav a.nav-link:hover,
  #vq-dotnav a.nav-link:focus,
  #vq-dotnav a.nav-link.active {
    background: var(--vq-quarternary, #2BB673);
    border-color: var(--vq-quarternary, #2BB673);
    box-shadow: 0 0 12px rgba(139, 198, 68, .65); /* --vq-quinary glow */
    transform: scale(1.15);
    outline: none;
  }
  /* Hide on tablet/phone, matching the theme's landing-page dot-nav behavior */
  @media (max-width: 991.98px) {
    #vq-dotnav { display: none; }
  }
</style>

<nav id="vq-dotnav" class="nav" aria-label="<?php esc_attr_e( 'Section navigation', 'pegasus-child' ); ?>">
  <ul>
    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="left" title="<?php esc_attr_e( 'Services', 'pegasus-child' ); ?>">
      <a class="nav-link" href="#services"></a>
    </li>
    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="left" title="<?php esc_attr_e( 'AI', 'pegasus-child' ); ?>">
      <a class="nav-link" href="#ai"></a>
    </li>
    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="left" title="<?php esc_attr_e( 'Process', 'pegasus-child' ); ?>">
      <a class="nav-link" href="#process"></a>
    </li>
    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="left" title="<?php esc_attr_e( 'Work', 'pegasus-child' ); ?>">
      <a class="nav-link" href="#work"></a>
    </li>
    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="left" title="<?php esc_attr_e( 'Pegasus', 'pegasus-child' ); ?>">
      <a class="nav-link" href="#pegasus"></a>
    </li>
    <li class="nav-item" data-bs-toggle="tooltip" data-bs-placement="left" title="<?php esc_attr_e( 'Contact', 'pegasus-child' ); ?>">
      <a class="nav-link" href="#contact"></a>
    </li>
  </ul>
</nav>

<script>
(function () {
  /* ---- Section dot-nav: scrollspy + tooltips (Bootstrap 5) ----
     Deferred to window 'load' because Bootstrap's bundle is enqueued in the
     footer, so window.bootstrap is not yet defined while this inline script
     is parsed. */
  function initDotnav() {
    if (!window.bootstrap) { return; }
    var dotnav = document.getElementById('vq-dotnav');
    if (!dotnav) { return; }

    if (bootstrap.ScrollSpy) {
      new bootstrap.ScrollSpy(document.body, {
        target: '#vq-dotnav',
        smoothScroll: true
      });
    }
    if (bootstrap.Tooltip) {
      dotnav.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el, { placement: 'left' });
      });
    }
  }

  if (window.bootstrap) {
    initDotnav();
  } else {
    window.addEventListener('load', initDotnav);
  }
})();
</script>

<script>
(function () {

  /* ---- Typewriter ---- */
  var line1El = document.getElementById('vq-line1');
  var line2El = document.getElementById('vq-line2');
  var cur1    = document.getElementById('vq-cur1');
  var cur2    = document.getElementById('vq-cur2');

  function typewriter(el, text, speed, onDone) {
    var i = 0;
    el.textContent = '';
    var id = setInterval(function () {
      i++;
      el.textContent = text.slice(0, i);
      if (i >= text.length) { clearInterval(id); if (onDone) onDone(); }
    }, speed);
  }

  if (line1El) {
    typewriter(line1El, 'If you can dream it, we can build it.', 45, function () {
      if (cur1) cur1.style.display = 'none';
      if (cur2) cur2.style.display = 'inline';
      if (line2El) typewriter(line2El, 'Software development in Atlanta.', 35);
    });
  }

  /* ---- Starfield canvas ---- */
  var sfCanvas = document.getElementById('vq-starfield');
  if (sfCanvas) {
    var sfCtx = sfCanvas.getContext('2d');
    var sfW, sfH, stars;
    var sfColors = ['#FFFFFF','#FFFFFF','#FFF1F7','#C9B3FF','#FF8AC8'];

    function initStars() {
      sfW = sfCanvas.width  = sfCanvas.offsetWidth;
      sfH = sfCanvas.height = sfCanvas.offsetHeight;
      stars = [];
      for (var i = 0; i < 140; i++) {
        stars.push({
          x: Math.random() * sfW,
          y: Math.random() * sfH,
          s: Math.random() < 0.15 ? 2 : 1,
          tw: Math.random() * Math.PI * 2,
          sp: 0.02 + Math.random() * 0.05,
          c: sfColors[Math.floor(Math.random() * sfColors.length)]
        });
      }
    }

    function tickStars() {
      sfCtx.clearRect(0, 0, sfW, sfH);
      for (var i = 0; i < stars.length; i++) {
        var st = stars[i];
        st.tw += st.sp;
        var a = 0.3 + Math.abs(Math.sin(st.tw)) * 0.7;
        sfCtx.fillStyle = st.c;
        sfCtx.globalAlpha = a;
        sfCtx.fillRect(st.x, st.y, st.s, st.s);
      }
      sfCtx.globalAlpha = 1;
      requestAnimationFrame(tickStars);
    }

    initStars();
    tickStars();
    window.addEventListener('resize', initStars);
  }

  /* ---- Pixel particles canvas ---- */
  var ptCanvas = document.getElementById('vq-particles');
  if (ptCanvas) {
    var ptCtx = ptCanvas.getContext('2d');
    var ptW, ptH, parts;
    var ptColors = ['#FF2D95','#FFE14D','#2AD4FF'];

    function initParts() {
      ptW = ptCanvas.width  = ptCanvas.offsetWidth;
      ptH = ptCanvas.height = ptCanvas.offsetHeight;
      parts = [];
      for (var i = 0; i < 40; i++) {
        parts.push({
          x: Math.random() * ptW,
          y: ptH + Math.random() * ptH,
          vy: 0.2 + Math.random() * 0.5,
          s: Math.random() < 0.3 ? 3 : 2,
          c: ptColors[Math.floor(Math.random() * ptColors.length)],
          a: 0.2 + Math.random() * 0.6
        });
      }
    }

    function tickParts() {
      ptCtx.clearRect(0, 0, ptW, ptH);
      for (var i = 0; i < parts.length; i++) {
        var p = parts[i];
        p.y -= p.vy;
        if (p.y < -10) { p.y = ptH + 20; p.x = Math.random() * ptW; }
        ptCtx.fillStyle = p.c;
        ptCtx.globalAlpha = p.a;
        ptCtx.fillRect(p.x, p.y, p.s, p.s);
      }
      ptCtx.globalAlpha = 1;
      requestAnimationFrame(tickParts);
    }

    initParts();
    tickParts();
    window.addEventListener('resize', initParts);
  }

  /* ---- AI agent panel animation ---- */
  var agentTick   = 0;
  var agentRows   = document.querySelectorAll('.vq-agent-row');
  var agentBar    = document.getElementById('vq-agent-bar');

  function tickAgents() {
    agentRows.forEach(function (row, i) {
      var color  = row.dataset.color || 'var(--vq-quinary)';
      var arrow  = row.querySelector('.vq-agent-arrow');
      var state  = row.querySelector('.vq-agent-state');
      if (i === agentTick) {
        arrow.textContent  = '▸';
        arrow.style.color  = color;
        state.textContent  = '[WORK]';
        state.style.color  = color;
      } else {
        arrow.textContent  = '•';
        arrow.style.color  = color;
        state.textContent  = '[IDLE]';
        state.style.color  = 'var(--vq-ink-faint)';
      }
    });
    if (agentBar) agentBar.style.width = (25 + agentTick * 20) + '%';
    agentTick = (agentTick + 1) % 4;
  }

  setInterval(tickAgents, 1400);
  tickAgents();

})();
</script>

<?php get_footer(); ?>
