<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet
    version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
    xmlns:s="http://www.sitemaps.org/schemas/sitemap/0.9"
    xmlns:xhtml="http://www.w3.org/1999/xhtml"
    xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"
    xmlns:mageos="urn:mageos:hreflang:sitemap"
    exclude-result-prefixes="s xhtml image mageos">

    <xsl:output method="html" encoding="UTF-8" indent="yes" doctype-system="about:legacy-compat"/>

    <xsl:template match="/">
        <html lang="en">
            <head>
                <meta charset="UTF-8"/>
                <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
                <title>Sitemap</title>
                <link rel="preconnect" href="https://fonts.googleapis.com"/>
                <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous"/>
                <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
                <xsl:call-template name="mageos:base-styles"/>
                <!-- =========================================================
                     EXTENSION POINT: mageos:custom-head-styles
                     Add extra <style> blocks or <link rel="stylesheet"> here.
                     ========================================================= -->
                <xsl:call-template name="mageos:custom-head-styles"/>
                <!-- =========================================================
                     EXTENSION POINT: mageos:custom-head-scripts
                     Add <script> tags or preload hints here.
                     ========================================================= -->
                <xsl:call-template name="mageos:custom-head-scripts"/>
            </head>
            <body>
                <xsl:call-template name="mageos:page-header"/>
                <main class="sitemap-main" role="main">
                    <xsl:choose>
                        <xsl:when test="s:sitemapindex">
                            <xsl:call-template name="mageos:render-index"/>
                        </xsl:when>
                        <xsl:otherwise>
                            <xsl:call-template name="mageos:render-urlset"/>
                        </xsl:otherwise>
                    </xsl:choose>
                </main>
                <xsl:call-template name="mageos:page-footer"/>
            </body>
        </html>
    </xsl:template>

    <xsl:template name="mageos:base-styles">
        <style>
            :root {
                /* Colour palette (MageOS m137 neutral scale) */
                --m137-neutral-10:  #1B1B1B;
                --m137-neutral-20:  #303030;
                --m137-neutral-30:  #474747;
                --m137-neutral-40:  #5E5E5E;
                --m137-neutral-50:  #777777;
                --m137-neutral-60:  #919191;
                --m137-neutral-70:  #ABABAB;
                --m137-neutral-80:  #C6C6C6;
                --m137-neutral-90:  #E2E2E2;
                --m137-neutral-95:  #F1F1F1;
                --m137-neutral-98:  #F9F9F9;
                --m137-white:       #FFFFFF;

                /* MageOS brand */
                --m137-brand-primary:   #F37121;
                --m137-brand-secondary: #FF9234;

                /* Semantic blue (actions / links) */
                --m137-blue-50:  #0072F2;
                --m137-blue-60:  #4D8EFF;
                --m137-blue-90:  #D8E2FF;
                --m137-blue-95:  #EDF0FF;

                /* Typography */
                --m137-font-family: 'Inter', 'Helvetica Neue', Helvetica, Arial, sans-serif;
                --m137-font-size-base: 14px;
                --m137-font-size-sm:   12px;
                --m137-font-size-xs:   11px;
                --m137-font-size-lg:   16px;
                --m137-font-size-xl:   20px;
                --m137-line-height: 1.36;

                /* Border radius */
                --m137-radius-xs:  4px;
                --m137-radius-s:   8px;
                --m137-radius-m:  12px;
                --m137-radius-l:  16px;

                /* Spacing */
                --m137-space-xs:  4px;
                --m137-space-s:   8px;
                --m137-space-m:  12px;
                --m137-space-base: 16px;
                --m137-space-l:  24px;
                --m137-space-xl: 32px;

                /* Shadows */
                --m137-shadow-card:    0 1px 3px 0 rgba(0,0,0,.08), 0 1px 2px -1px rgba(0,0,0,.06);
                --m137-shadow-header:  0 1px 0 0 var(--m137-neutral-90);

                /* Page layout */
                --m137-page-bg:         var(--m137-neutral-95);
                --m137-card-bg:         var(--m137-white);
                --m137-header-bg:       var(--m137-white);
                --m137-header-height:   60px;
            }

            *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

            html { font-size: var(--m137-font-size-base); }

            body {
                font-family: var(--m137-font-family);
                font-size: var(--m137-font-size-base);
                line-height: var(--m137-line-height);
                color: var(--m137-neutral-20);
                background-color: var(--m137-page-bg);
                min-height: 100vh;
            }

            a {
                color: var(--m137-blue-50);
                text-decoration: none;
            }
            a:hover { color: var(--m137-blue-60); text-decoration: underline; }

            .sitemap-header {
                position: sticky;
                top: 0;
                z-index: 100;
                background: var(--m137-header-bg);
                box-shadow: var(--m137-shadow-header);
                height: var(--m137-header-height);
                display: flex;
                align-items: center;
                padding: 0 var(--m137-space-l);
                gap: var(--m137-space-base);
            }
            .sitemap-header__logo {
                display: flex;
                align-items: center;
                gap: var(--m137-space-s);
                flex-shrink: 0;
            }
            .sitemap-header__logo svg { display: block; }
            .sitemap-header__divider {
                width: 1px;
                height: 24px;
                background: var(--m137-neutral-90);
                flex-shrink: 0;
            }
            .sitemap-header__title {
                font-size: var(--m137-font-size-lg);
                font-weight: 600;
                color: var(--m137-neutral-10);
                white-space: nowrap;
            }
            .sitemap-header__meta {
                margin-left: auto;
                display: flex;
                align-items: center;
                gap: var(--m137-space-s);
                flex-wrap: wrap;
            }
            .sitemap-header__extra {
                /* Extension point: mageos:custom-header renders here */
                display: contents;
            }

            .sitemap-main {
                padding: var(--m137-space-l);
                max-width: 1440px;
                margin: 0 auto;
            }

            .sitemap-stats {
                display: flex;
                gap: var(--m137-space-s);
                margin-bottom: var(--m137-space-base);
                flex-wrap: wrap;
            }
            .sitemap-stat {
                display: inline-flex;
                align-items: center;
                gap: var(--m137-space-xs);
                padding: var(--m137-space-xs) var(--m137-space-s);
                background: var(--m137-card-bg);
                border: 1px solid var(--m137-neutral-90);
                border-radius: var(--m137-radius-xs);
                font-size: var(--m137-font-size-sm);
                color: var(--m137-neutral-40);
            }
            .sitemap-stat__value {
                font-weight: 600;
                color: var(--m137-neutral-20);
            }

            .sitemap-card {
                background: var(--m137-card-bg);
                border: 1px solid var(--m137-neutral-90);
                border-radius: var(--m137-radius-s);
                box-shadow: var(--m137-shadow-card);
                overflow: hidden;
            }

            .sitemap-table-wrap {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            table.sitemap-table {
                width: 100%;
                border-collapse: collapse;
                font-size: var(--m137-font-size-sm);
            }
            .sitemap-table th {
                background: var(--m137-neutral-95);
                color: var(--m137-neutral-10);
                font-weight: 600;
                font-size: var(--m137-font-size-xs);
                text-transform: uppercase;
                letter-spacing: .04em;
                padding: var(--m137-space-s) var(--m137-space-m);
                border-bottom: 1px solid var(--m137-neutral-90);
                white-space: nowrap;
                text-align: left;
            }
            .sitemap-table th:first-child { padding-left: var(--m137-space-base); }
            .sitemap-table td {
                padding: var(--m137-space-s) var(--m137-space-m);
                border-bottom: 1px solid var(--m137-neutral-90);
                vertical-align: top;
                color: var(--m137-neutral-20);
            }
            .sitemap-table td:first-child { padding-left: var(--m137-space-base); }
            .sitemap-table tbody tr:last-child td { border-bottom: none; }
            .sitemap-table tbody tr:nth-child(even) td {
                background-color: var(--m137-neutral-98);
            }
            .sitemap-table tbody tr:hover td {
                background-color: var(--m137-neutral-95) !important;
            }

            /* URL cell */
            .cell-url { word-break: break-all; min-width: 240px; }
            .cell-url a { font-weight: 500; }

            /* Muted / secondary text */
            .text-muted {
                color: var(--m137-neutral-50);
                font-size: var(--m137-font-size-xs);
            }

            .badge {
                display: inline-flex;
                align-items: center;
                padding: 2px var(--m137-space-xs);
                border-radius: var(--m137-radius-xs);
                font-size: var(--m137-font-size-xs);
                font-weight: 500;
                white-space: nowrap;
            }
            .badge-neutral {
                background: var(--m137-neutral-90);
                color: var(--m137-neutral-30);
            }
            .badge-blue {
                background: var(--m137-blue-95);
                color: var(--m137-blue-50);
            }
            .badge-brand {
                background: #FFF0E6;
                color: #C05A10;
            }

            .hreflang-summary {
                cursor: pointer;
                list-style: none;
                display: inline-flex;
                align-items: center;
                gap: var(--m137-space-xs);
                padding: 2px var(--m137-space-xs);
                border-radius: var(--m137-radius-xs);
                font-size: var(--m137-font-size-xs);
                font-weight: 500;
                background: var(--m137-blue-95);
                color: var(--m137-blue-50);
                border: 1px solid var(--m137-blue-90);
                user-select: none;
            }
            .hreflang-summary::-webkit-details-marker { display: none; }
            .hreflang-summary::marker { display: none; }
            .hreflang-summary .arrow { font-style: normal; font-size: 9px; }
            details[open] .hreflang-summary .arrow { transform: rotate(90deg); display: inline-block; }
            .hreflang-list {
                margin-top: var(--m137-space-xs);
                display: flex;
                flex-direction: column;
                gap: 3px;
            }
            .hreflang-entry {
                display: flex;
                align-items: baseline;
                gap: var(--m137-space-xs);
                font-size: var(--m137-font-size-xs);
                padding: 2px 0;
            }
            .hreflang-locale {
                flex-shrink: 0;
                min-width: 52px;
                padding: 1px var(--m137-space-xs);
                border-radius: 3px;
                background: var(--m137-neutral-90);
                color: var(--m137-neutral-30);
                font-weight: 600;
                font-size: 10px;
                text-align: center;
            }
            .hreflang-url {
                color: var(--m137-blue-50);
                word-break: break-all;
                font-size: var(--m137-font-size-xs);
            }

            .images-count {
                display: inline-flex;
                align-items: center;
                gap: var(--m137-space-xs);
                font-size: var(--m137-font-size-xs);
                color: var(--m137-neutral-50);
            }

            .index-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                gap: var(--m137-space-base);
            }
            .index-card {
                background: var(--m137-card-bg);
                border: 1px solid var(--m137-neutral-90);
                border-radius: var(--m137-radius-s);
                box-shadow: var(--m137-shadow-card);
                padding: var(--m137-space-base);
                display: flex;
                flex-direction: column;
                gap: var(--m137-space-s);
                transition: box-shadow .15s ease, border-color .15s ease;
            }
            .index-card:hover {
                box-shadow: 0 4px 12px 0 rgba(0,0,0,.12);
                border-color: var(--m137-neutral-80);
            }
            .index-card__loc { font-weight: 600; word-break: break-all; }
            .index-card__meta { font-size: var(--m137-font-size-xs); color: var(--m137-neutral-50); }

            .sitemap-footer {
                margin-top: var(--m137-space-xl);
                padding: var(--m137-space-base) var(--m137-space-l);
                border-top: 1px solid var(--m137-neutral-90);
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: var(--m137-space-s);
            }
            .sitemap-footer__brand {
                display: flex;
                align-items: center;
                gap: var(--m137-space-s);
                color: var(--m137-neutral-50);
                font-size: var(--m137-font-size-xs);
            }
            .sitemap-footer__extra { font-size: var(--m137-font-size-xs); color: var(--m137-neutral-60); }

            .section-heading {
                font-size: var(--m137-font-size-lg);
                font-weight: 700;
                color: var(--m137-neutral-10);
                margin-bottom: var(--m137-space-m);
            }

            @media (max-width: 768px) {
                .sitemap-main { padding: var(--m137-space-s); }
                .sitemap-header { padding: 0 var(--m137-space-s); }
                .sitemap-footer { padding: var(--m137-space-s); }
                .sitemap-table th, .sitemap-table td { padding: var(--m137-space-xs) var(--m137-space-s); }
            }
        </style>
    </xsl:template>
    <xsl:template name="mageos:custom-head-styles"/>
    <xsl:template name="mageos:custom-head-scripts"/>
    <xsl:template name="mageos:page-header">
        <header class="sitemap-header" role="banner">
            <div class="sitemap-header__logo">
                <!-- MageOS logo (inline SVG, no external dependency) -->
                <svg width="28" height="28" viewBox="0 0 126 61" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="MageOS" role="img">
                    <path d="M42.1508 48.5001L42.1568 24.5004L21.3043 36.5002V60.5L42.1508 48.5001Z" fill="#FF9234"/>
                    <path d="M83.8437 48.5001L83.8499 24.5004L63.0032 36.5002V60.5L83.8437 48.5001Z" fill="#FF9234"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.45752 24.4997L42.1565 0.5L62.997 12.4999L83.8492 0.5L125.542 24.4997L104.696 36.4996V60.4994L83.8437 48.5001L83.8499 24.5004L63.0032 36.5002V60.5L42.1508 48.5001L42.1568 24.5004L21.3043 36.5002V60.5L0.45752 48.4995V24.4997Z" fill="#F37121"/>
                    <path d="M125.542 24.4997L125.542 48.5001L104.696 60.4994V36.4996L125.542 24.4997Z" fill="#FF9234"/>
                </svg>
            </div>
            <div class="sitemap-header__divider" aria-hidden="true"/>
            <span class="sitemap-header__title">Sitemap</span>
            <div class="sitemap-header__meta">
                <xsl:call-template name="mageos:custom-header"/>
            </div>
        </header>
    </xsl:template>

    <xsl:template name="mageos:custom-header"/>

    <xsl:template name="mageos:render-urlset">
        <xsl:variable name="total"    select="count(s:urlset/s:url)"/>
        <xsl:variable name="withImg"  select="count(s:urlset/s:url[image:image])"/>
        <xsl:variable name="withLang" select="count(s:urlset/s:url[xhtml:link])"/>
        <div class="sitemap-stats" role="region" aria-label="Sitemap statistics">
            <div class="sitemap-stat">
                <span>URLs</span>
                <span class="sitemap-stat__value"><xsl:value-of select="$total"/></span>
            </div>
            <xsl:if test="$withImg &gt; 0">
                <div class="sitemap-stat">
                    <span>With images</span>
                    <span class="sitemap-stat__value"><xsl:value-of select="$withImg"/></span>
                </div>
            </xsl:if>
            <xsl:if test="$withLang &gt; 0">
                <div class="sitemap-stat">
                    <span>With hreflang</span>
                    <span class="sitemap-stat__value"><xsl:value-of select="$withLang"/></span>
                </div>
            </xsl:if>
        </div>

        <div class="sitemap-card">
            <div class="sitemap-table-wrap">
                <table class="sitemap-table" aria-label="Sitemap URLs">
                    <thead>
                        <tr>
                            <th scope="col">URL</th>
                            <th scope="col">Last Modified</th>
                            <th scope="col">Change Freq</th>
                            <th scope="col">Priority</th>
                            <th scope="col">Images</th>
                            <th scope="col">Hreflang</th>
                            <xsl:call-template name="mageos:custom-table-head-cells"/>
                        </tr>
                    </thead>
                    <tbody>
                        <xsl:for-each select="s:urlset/s:url">
                            <xsl:call-template name="mageos:url-row"/>
                        </xsl:for-each>
                    </tbody>
                </table>
            </div>
        </div>
    </xsl:template>

    <xsl:template name="mageos:custom-table-head-cells"/>

    <xsl:template name="mageos:url-row">
        <tr>
            <!-- URL -->
            <td class="cell-url">
                <a href="{s:loc}" target="_blank" rel="noopener noreferrer">
                    <xsl:value-of select="s:loc"/>
                </a>
            </td>

            <!-- Last modified -->
            <td>
                <xsl:choose>
                    <xsl:when test="s:lastmod">
                        <xsl:value-of select="substring(s:lastmod, 1, 10)"/>
                    </xsl:when>
                    <xsl:otherwise>
                        <span class="text-muted">—</span>
                    </xsl:otherwise>
                </xsl:choose>
            </td>

            <!-- Change frequency -->
            <td>
                <xsl:choose>
                    <xsl:when test="s:changefreq">
                        <span class="badge badge-neutral">
                            <xsl:value-of select="s:changefreq"/>
                        </span>
                    </xsl:when>
                    <xsl:otherwise><span class="text-muted">—</span></xsl:otherwise>
                </xsl:choose>
            </td>

            <!-- Priority -->
            <td>
                <xsl:choose>
                    <xsl:when test="s:priority">
                        <span class="badge badge-brand">
                            <xsl:value-of select="s:priority"/>
                        </span>
                    </xsl:when>
                    <xsl:otherwise><span class="text-muted">—</span></xsl:otherwise>
                </xsl:choose>
            </td>

            <!-- Images -->
            <td>
                <xsl:choose>
                    <xsl:when test="image:image">
                        <span class="images-count">
                            <xsl:value-of select="count(image:image)"/>
                        </span>
                    </xsl:when>
                    <xsl:otherwise><span class="text-muted">—</span></xsl:otherwise>
                </xsl:choose>
            </td>

            <!-- Hreflang -->
            <td>
                <xsl:call-template name="mageos:hreflang-cell"/>
            </td>

            <xsl:call-template name="mageos:custom-row-cells"/>
        </tr>
    </xsl:template>

    <xsl:template name="mageos:hreflang-cell">
        <xsl:choose>
            <xsl:when test="xhtml:link">
                <details>
                    <summary class="hreflang-summary">
                        <i class="arrow" aria-hidden="true">&#9658;</i>
                        <xsl:value-of select="count(xhtml:link)"/>
                        <xsl:text> lang</xsl:text>
                        <xsl:if test="count(xhtml:link) != 1">s</xsl:if>
                    </summary>
                    <div class="hreflang-list" role="list">
                        <xsl:for-each select="xhtml:link">
                            <div class="hreflang-entry" role="listitem">
                                <span class="hreflang-locale">
                                    <xsl:value-of select="@hreflang"/>
                                </span>
                                <a class="hreflang-url" href="{@href}" target="_blank" rel="noopener noreferrer">
                                    <xsl:value-of select="@href"/>
                                </a>
                            </div>
                        </xsl:for-each>
                    </div>
                </details>
            </xsl:when>
            <xsl:otherwise>
                <span class="text-muted">—</span>
            </xsl:otherwise>
        </xsl:choose>
    </xsl:template>

    <xsl:template name="mageos:custom-row-cells"/>

    <xsl:template name="mageos:render-index">
        <xsl:variable name="total" select="count(s:sitemapindex/s:sitemap)"/>

        <div class="sitemap-stats">
            <div class="sitemap-stat">
                <span>Sitemaps</span>
                <span class="sitemap-stat__value"><xsl:value-of select="$total"/></span>
            </div>
        </div>

        <p class="section-heading">Sitemap Index</p>

        <div class="index-grid">
            <xsl:for-each select="s:sitemapindex/s:sitemap">
                <div class="index-card">
                    <div class="index-card__loc">
                        <a href="{s:loc}" target="_blank" rel="noopener noreferrer">
                            <xsl:value-of select="s:loc"/>
                        </a>
                    </div>
                    <xsl:if test="s:lastmod">
                        <div class="index-card__meta">
                            Last modified: <xsl:value-of select="substring(s:lastmod, 1, 10)"/>
                        </div>
                    </xsl:if>
                </div>
            </xsl:for-each>
        </div>
    </xsl:template>

    <xsl:template name="mageos:page-footer">
        <footer class="sitemap-footer" role="contentinfo">
            <div class="sitemap-footer__brand">
                <svg width="16" height="16" viewBox="0 0 126 61" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M42.1508 48.5001L42.1568 24.5004L21.3043 36.5002V60.5L42.1508 48.5001Z" fill="#FF9234"/>
                    <path d="M83.8437 48.5001L83.8499 24.5004L63.0032 36.5002V60.5L83.8437 48.5001Z" fill="#FF9234"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.45752 24.4997L42.1565 0.5L62.997 12.4999L83.8492 0.5L125.542 24.4997L104.696 36.4996V60.4994L83.8437 48.5001L83.8499 24.5004L63.0032 36.5002V60.5L42.1508 48.5001L42.1568 24.5004L21.3043 36.5002V60.5L0.45752 48.4995V24.4997Z" fill="#F37121"/>
                    <path d="M125.542 24.4997L125.542 48.5001L104.696 60.4994V36.4996L125.542 24.4997Z" fill="#FF9234"/>
                </svg>
                Generated by MageOS_Hreflang
            </div>
            <div class="sitemap-footer__extra">
                <xsl:call-template name="mageos:custom-footer"/>
            </div>
        </footer>
    </xsl:template>
    <xsl:template name="mageos:custom-footer"/>

</xsl:stylesheet>
