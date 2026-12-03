<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/page.html.twig */
class __TwigTemplate_550dee26145ec66b48df6df20bddc3bd extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
            'main' => [$this, 'block_main'],
            'topbar' => [$this, 'block_topbar'],
            'sidebar_first' => [$this, 'block_sidebar_first'],
            'highlighted' => [$this, 'block_highlighted'],
            'breadcrumb' => [$this, 'block_breadcrumb'],
            'action_links' => [$this, 'block_action_links'],
            'help' => [$this, 'block_help'],
            'content' => [$this, 'block_content'],
            'sidebar_second' => [$this, 'block_sidebar_second'],
            'collapse_left' => [$this, 'block_collapse_left'],
            'collapse_right' => [$this, 'block_collapse_right'],
            'footer' => [$this, 'block_footer'],
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 59
        $context["container"] = (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["theme"] ?? null), "settings", [], "any", false, false, true, 59), "fluid_container", [], "any", false, false, true, 59)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("container-fluid") : ("container"));
        // line 61
        yield "
    ";
        // line 64
        yield "        ";
        // line 65
        yield "        ";
        // line 93
        yield "
";
        // line 120
        yield "<header class=\"apicStickyHeader section-header\">
  <div class=\"sandbox-top-strip\">
    <!-- LEFT -->
    <div class=\"sandbox-logo\">
    <a href=\"/devcustportal/portal/\">  <img src=\"/devcustportal/portal/sites/devcustportal.portal.developer.pronteff.com/files/inline-images/CSB Main Logo_CSB Bank_Primary Logo (1).jpg\" alt=\"CSB Bank\"></a>
    </div>

    <!-- CENTER -->
    <div class=\"sandbox-title\">
      Welcome to the <strong>CSB API Hub Platform</strong> <span> - Where Innovation Meets Imagination </span>
    </div>

    <!-- RIGHT -->
   ";
        // line 146
        yield "   <div class=\"strip-btn\">Sandbox</div>

  </div>
  <div class=\"fixed-header img-header\">
    ";
        // line 151
        yield "    ";
        // line 152
        yield "
    <nav class=\"navbar navbar-expand-lg navbar-dark\">
      <button class=\"navbar-toggler navbar-toggler-right\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navb\">
        <span class=\"navbar-toggler-icon\">
          <i class=\"fa fa-bars\"> </i>
        </span>
      </button>

      <div class=\"collapse navbar-collapse\" id=\"navb\">
      <div class=\"open-api-badge\">
      <span class=\"open-text\">
        API
      </span>
      <span class=\"open-sub\">
        Hub Platform
      </span>
    </div>
           ";
        // line 169
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navigation", [], "any", false, false, true, 169), "html", null, true);
        yield "
          ";
        // line 170
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navigation_right", [], "any", false, false, true, 170), "html", null, true);
        yield "
      </div>
     
     
    </nav>
  
  </div>
</header>



";
        // line 182
        yield from $this->unwrap()->yieldBlock('main', $context, $blocks);
        // line 261
        yield "
";
        // line 263
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "collapse_left", [], "any", false, false, true, 263)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 264
            yield "  ";
            yield from $this->unwrap()->yieldBlock('collapse_left', $context, $blocks);
        }
        // line 268
        yield "
";
        // line 270
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "collapse_right", [], "any", false, false, true, 270)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 271
            yield "  ";
            yield from $this->unwrap()->yieldBlock('collapse_right', $context, $blocks);
        }
        // line 275
        yield "
";
        // line 276
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 276)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 277
            yield "  ";
            yield from $this->unwrap()->yieldBlock('footer', $context, $blocks);
        }
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["theme", "page", "content_attributes", "breadcrumb", "action_links"]);        yield from [];
    }

    // line 182
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_main(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 183
        yield "  <div role=\"main\" class=\"apicMainContent main-container ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["container"] ?? null), "html", null, true);
        yield " js-quickedit-main-content\">
    <div class=\"row\">

      ";
        // line 187
        yield "      ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "topbar", [], "any", false, false, true, 187)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 188
            yield "        ";
            yield from $this->unwrap()->yieldBlock('topbar', $context, $blocks);
            // line 193
            yield "      ";
        }
        // line 194
        yield "
      ";
        // line 196
        yield "      ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 196)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 197
            yield "        ";
            yield from $this->unwrap()->yieldBlock('sidebar_first', $context, $blocks);
            // line 204
            yield "      ";
        }
        // line 205
        yield "
      ";
        // line 207
        yield "      ";
        $context["content_classes"] = [(((CoreExtension::getAttribute($this->env, $this->source,         // line 208
($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 208) && CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 208))) ? ("col-sm-6") : ("")), (((CoreExtension::getAttribute($this->env, $this->source,         // line 209
($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 209) && Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 209)))) ? ("col-sm-10") : ("")), (((CoreExtension::getAttribute($this->env, $this->source,         // line 210
($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 210) && Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 210)))) ? ("col-sm-10") : ("")), (((Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source,         // line 211
($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 211)) && Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 211)))) ? ("col-sm-12") : (""))];
        // line 213
        yield "      <section";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["content_attributes"] ?? null), "addClass", [($context["content_classes"] ?? null)], "method", false, false, true, 213), "html", null, true);
        yield " aria-label=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Main content"));
        yield "\">

        ";
        // line 216
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 216)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 217
            yield "          ";
            yield from $this->unwrap()->yieldBlock('highlighted', $context, $blocks);
            // line 220
            yield "        ";
        }
        // line 221
        yield "
        ";
        // line 223
        yield "        ";
        if ((($tmp = ($context["breadcrumb"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 224
            yield "          ";
            yield from $this->unwrap()->yieldBlock('breadcrumb', $context, $blocks);
            // line 227
            yield "        ";
        }
        // line 228
        yield "
        ";
        // line 230
        yield "        ";
        if ((($tmp = ($context["action_links"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 231
            yield "          ";
            yield from $this->unwrap()->yieldBlock('action_links', $context, $blocks);
            // line 234
            yield "        ";
        }
        // line 235
        yield "
        ";
        // line 237
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "help", [], "any", false, false, true, 237)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 238
            yield "          ";
            yield from $this->unwrap()->yieldBlock('help', $context, $blocks);
            // line 241
            yield "        ";
        }
        // line 242
        yield "
        ";
        // line 244
        yield "        ";
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 248
        yield "      </section>

      ";
        // line 251
        yield "      ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 251)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 252
            yield "        ";
            yield from $this->unwrap()->yieldBlock('sidebar_second', $context, $blocks);
            // line 257
            yield "      ";
        }
        // line 258
        yield "    </div>
  </div>
";
        yield from [];
    }

    // line 188
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_topbar(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 189
        yield "          <div class=\"col-sm-12\">
            ";
        // line 190
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "topbar", [], "any", false, false, true, 190), "html", null, true);
        yield "
          </div>
        ";
        yield from [];
    }

    // line 197
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_sidebar_first(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 198
        yield "          <aside class=\"col-sm-2\" role=\"complementary\">
            <div class=\"side-leftMenu\">
                ";
        // line 200
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 200), "html", null, true);
        yield "
            </div>    
          </aside>
        ";
        yield from [];
    }

    // line 217
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_highlighted(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 218
        yield "            <div class=\"highlighted\">";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 218), "html", null, true);
        yield "</div>
          ";
        yield from [];
    }

    // line 224
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_breadcrumb(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 225
        yield "            ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["breadcrumb"] ?? null), "html", null, true);
        yield "
          ";
        yield from [];
    }

    // line 231
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_action_links(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 232
        yield "            <ul class=\"action-links\">";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["action_links"] ?? null), "html", null, true);
        yield "</ul>
          ";
        yield from [];
    }

    // line 238
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_help(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 239
        yield "            ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "help", [], "any", false, false, true, 239), "html", null, true);
        yield "
          ";
        yield from [];
    }

    // line 244
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 245
        yield "          <a id=\"main-content\"></a>
          ";
        // line 246
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 246), "html", null, true);
        yield "
        ";
        yield from [];
    }

    // line 252
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_sidebar_second(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 253
        yield "          <aside class=\"col-sm-2\" role=\"complementary\">
            ";
        // line 254
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 254), "html", null, true);
        yield "
          </aside>
        ";
        yield from [];
    }

    // line 264
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_collapse_left(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 265
        yield "    ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "collapse_left", [], "any", false, false, true, 265), "html", null, true);
        yield "
  ";
        yield from [];
    }

    // line 271
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_collapse_right(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 272
        yield "    ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "collapse_right", [], "any", false, false, true, 272), "html", null, true);
        yield "
  ";
        yield from [];
    }

    // line 277
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_footer(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 278
        yield "    <footer class=\"footer ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["container"] ?? null), "html", null, true);
        yield "\" role=\"contentinfo\">
      ";
        // line 279
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 279), "html", null, true);
        yield "
    </footer>
  ";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/page.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  460 => 279,  455 => 278,  448 => 277,  440 => 272,  433 => 271,  425 => 265,  418 => 264,  410 => 254,  407 => 253,  400 => 252,  393 => 246,  390 => 245,  383 => 244,  375 => 239,  368 => 238,  360 => 232,  353 => 231,  345 => 225,  338 => 224,  330 => 218,  323 => 217,  314 => 200,  310 => 198,  303 => 197,  295 => 190,  292 => 189,  285 => 188,  278 => 258,  275 => 257,  272 => 252,  269 => 251,  265 => 248,  262 => 244,  259 => 242,  256 => 241,  253 => 238,  250 => 237,  247 => 235,  244 => 234,  241 => 231,  238 => 230,  235 => 228,  232 => 227,  229 => 224,  226 => 223,  223 => 221,  220 => 220,  217 => 217,  214 => 216,  206 => 213,  204 => 211,  203 => 210,  202 => 209,  201 => 208,  199 => 207,  196 => 205,  193 => 204,  190 => 197,  187 => 196,  184 => 194,  181 => 193,  178 => 188,  175 => 187,  168 => 183,  161 => 182,  153 => 277,  151 => 276,  148 => 275,  144 => 271,  142 => 270,  139 => 268,  135 => 264,  133 => 263,  130 => 261,  128 => 182,  114 => 170,  110 => 169,  91 => 152,  89 => 151,  83 => 146,  68 => 120,  65 => 93,  63 => 65,  61 => 64,  58 => 61,  56 => 59,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
/**
 * @file
 * Default theme implementation to display a single page.
 *
 * The doctype, html, head and body tags are not in this template. Instead they
 * can be found in the html.html.twig template in this directory.
 *
 * Available variables:
 *
 * General utility variables:
 * - base_path: The base URL path of the Drupal installation. Will usually be
 *   \"/\" unless you have installed Drupal in a sub-directory.
 * - is_front: A flag indicating if the current page is the front page.
 * - logged_in: A flag indicating if the user is registered and signed in.
 * - is_admin: A flag indicating if the user has permission to access
 *   administration pages.
 *
 * Site identity:
 * - front_page: The URL of the front page. Use this instead of base_path when
 *   linking to the front page. This includes the language domain or prefix.
 *
 * Navigation:
 * - breadcrumb: The breadcrumb trail for the current page.
 *
 * Page content (in order of occurrence in the default page.html.twig):
 * - title_prefix: Additional output populated by modules, intended to be
 *   displayed in front of the main title tag that appears in the template.
 * - title: The page title, for use in the actual content.
 * - title_suffix: Additional output populated by modules, intended to be
 *   displayed after the main title tag that appears in the template.
 * - messages: Status and error messages. Should be displayed prominently.
 * - tabs: Tabs linking to any sub-pages beneath the current page (e.g., the
 *   view and edit tabs when displaying a node).
 * - action_links: Actions local to the page, such as \"Add menu\" on the menu
 *   administration interface.
 * - node: Fully loaded node, if there is an automatically-loaded node
 *   associated with the page and the node ID is the second argument in the
 *   page's path (e.g. node/12345 and node/12345/revisions, but not
 *   comment/reply/12345).
 *
 * Regions:
 * - page.header: Items for the header region.
 * - page.navigation: Items for the navigation region.
 * - page.navigation_collapsible: Items for the navigation (collapsible) region.
 * - page.highlighted: Items for the highlighted content region.
 * - page.help: Dynamic help text, mostly for admin pages.
 * - page.content: The main content of the current page.
 * - page.sidebar_first: Items for the first sidebar.
 * - page.sidebar_second: Items for the second sidebar.
 * - page.footer: Items for the footer region.
 *
 * @ingroup templates
 *
 * @see template_preprocess_page()
 * @see html.html.twig
 */
#}
{% set container = theme.settings.fluid_container ? 'container-fluid' : 'container' %}
{# Header #}

    {# {% block header %}
      <header class=\"apicStickyHeader section-header\"> #}
        {# Navbar #}
        {# {% if page.navigation or page.navigation_right %}
          {% block navbar %}
            {% set navbar_classes = [
            'row',
            'navbar',
            theme.settings.navbar_inverse ? 'navbar-inverse' : 'navbar-default',
            theme.settings.navbar_position ? 'navbar-' ~ theme.settings.navbar_position|clean_class : container,
            ] %}
            <div {{ navbar_attributes.addClass(navbar_classes) }} id=\"navbar\">
              {% if not navbar_attributes.hasClass(container) %}
              <div class=\"{{ container }}\">
                {% endif %}
                <div class=\"navbar-header col-md-8 col-sm-8 col-xs-3\">
                  {{ page.navigation }}
                </div>
                <div class=\"navbar-right col-md-4 col-sm-4 col-xs-9\">
                  {{ page.navigation_right }}
                </div>

                {% if not navbar_attributes.hasClass(container) %}
              </div>
              {% endif %}
            </div>
          {% endblock %}
        {% endif %}

      </header>
    {% endblock %} #}

{# <header class=\"apicStickyHeader section-header\">
  <div class=\"fixed-header img-header\" style=\"justify-content: flex-end;\">    
    <div class=\"user-and-notify-wrap\"></div>

    <nav class=\"navbar navbar-expand-lg navbar-dark\">
      <button class=\"navbar-toggler navbar-toggler-right\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navb\">
        <span class=\"navbar-toggler-icon\">
          <i class=\"fa fa-bars\"> </i>
        </span>
      </button>

      <div class=\"collapse navbar-collapse\" id=\"navb\">
           {{page.navigation}}
          {{ page.navigation_right }}
      </div>
     
     
    </nav>
    <h4 class=\"portal-Environment\">
      <img src=\"/sites/uatapiportal.csbuat.bank.in/files/inline-images/sandbox-logo.png\" alt=\"Sandbox Icon\" 
                 style=\"width: 20px; height: 20px; margin-right: 8px;\"/>
       <b>UAT-External</b>
       <span>Environment</span>
    </h4>
  </div>
</header>#}
<header class=\"apicStickyHeader section-header\">
  <div class=\"sandbox-top-strip\">
    <!-- LEFT -->
    <div class=\"sandbox-logo\">
    <a href=\"/devcustportal/portal/\">  <img src=\"/devcustportal/portal/sites/devcustportal.portal.developer.pronteff.com/files/inline-images/CSB Main Logo_CSB Bank_Primary Logo (1).jpg\" alt=\"CSB Bank\"></a>
    </div>

    <!-- CENTER -->
    <div class=\"sandbox-title\">
      Welcome to the <strong>CSB API Hub Platform</strong> <span> - Where Innovation Meets Imagination </span>
    </div>

    <!-- RIGHT -->
   {# <div class=\"sandbox-actions\">
      <div>
       <a href=\"/product\" class=\"strip-btn-outline\">View API Products</a>
      </div>

    
        {% if logged_in %}
  <a href=\"/home\" class=\"strip-btn\">Go to Dashboard</a>
{% else %}
  <a href=\"/user/register\" class=\"strip-btn\">Get Started</a>
{% endif %}
     
    </div> #}
   <div class=\"strip-btn\">Sandbox</div>

  </div>
  <div class=\"fixed-header img-header\">
    {# <a href=\"http://localhost/adp-portal/\" class=\"logo-clickable\"></a> #}
    {# <div class=\"user-and-notify-wrap\"></div> #}

    <nav class=\"navbar navbar-expand-lg navbar-dark\">
      <button class=\"navbar-toggler navbar-toggler-right\" type=\"button\" data-toggle=\"collapse\" data-target=\"#navb\">
        <span class=\"navbar-toggler-icon\">
          <i class=\"fa fa-bars\"> </i>
        </span>
      </button>

      <div class=\"collapse navbar-collapse\" id=\"navb\">
      <div class=\"open-api-badge\">
      <span class=\"open-text\">
        API
      </span>
      <span class=\"open-sub\">
        Hub Platform
      </span>
    </div>
           {{page.navigation}}
          {{ page.navigation_right }}
      </div>
     
     
    </nav>
  
  </div>
</header>



{# Main #}
{% block main %}
  <div role=\"main\" class=\"apicMainContent main-container {{ container }} js-quickedit-main-content\">
    <div class=\"row\">

      {# Top Bar #}
      {% if page.topbar %}
        {% block topbar %}
          <div class=\"col-sm-12\">
            {{ page.topbar }}
          </div>
        {% endblock %}
      {% endif %}

      {# Sidebar First #}
      {% if page.sidebar_first %}
        {% block sidebar_first %}
          <aside class=\"col-sm-2\" role=\"complementary\">
            <div class=\"side-leftMenu\">
                {{ page.sidebar_first }}
            </div>    
          </aside>
        {% endblock %}
      {% endif %}

      {# Content #}
      {% set content_classes = [
      page.sidebar_first and page.sidebar_second ? 'col-sm-6',
      page.sidebar_first and page.sidebar_second is empty ? 'col-sm-10',
      page.sidebar_second and page.sidebar_first is empty ? 'col-sm-10',
      page.sidebar_first is empty and page.sidebar_second is empty ? 'col-sm-12'
      ] %}
      <section{{ content_attributes.addClass(content_classes) }} aria-label=\"{{ 'Main content'|t }}\">

        {# Highlighted #}
        {% if page.highlighted %}
          {% block highlighted %}
            <div class=\"highlighted\">{{ page.highlighted }}</div>
          {% endblock %}
        {% endif %}

        {# Breadcrumbs #}
        {% if breadcrumb %}
          {% block breadcrumb %}
            {{ breadcrumb }}
          {% endblock %}
        {% endif %}

        {# Action Links #}
        {% if action_links %}
          {% block action_links %}
            <ul class=\"action-links\">{{ action_links }}</ul>
          {% endblock %}
        {% endif %}

        {# Help #}
        {% if page.help %}
          {% block help %}
            {{ page.help }}
          {% endblock %}
        {% endif %}

        {# Content #}
        {% block content %}
          <a id=\"main-content\"></a>
          {{ page.content }}
        {% endblock %}
      </section>

      {# Sidebar Second #}
      {% if page.sidebar_second %}
        {% block sidebar_second %}
          <aside class=\"col-sm-2\" role=\"complementary\">
            {{ page.sidebar_second }}
          </aside>
        {% endblock %}
      {% endif %}
    </div>
  </div>
{% endblock %}

{# Collapse Left#}
{% if page.collapse_left %}
  {% block collapse_left %}
    {{ page.collapse_left }}
  {% endblock %}
{% endif %}

{# Collapse Right#}
{% if page.collapse_right %}
  {% block collapse_right %}
    {{ page.collapse_right }}
  {% endblock %}
{% endif %}

{% if page.footer %}
  {% block footer %}
    <footer class=\"footer {{ container }}\" role=\"contentinfo\">
      {{ page.footer }}
    </footer>
  {% endblock %}
{% endif %}
", "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/page.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\sites\\devcustportal.portal.developer.pronteff.com\\themes\\csb_custom_theme\\templates\\page.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 59, "block" => 182, "if" => 263];
        static $filters = ["escape" => 169, "t" => 213];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                ['set', 'block', 'if'],
                ['escape', 't'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
