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

/* sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/page--search--content.html.twig */
class __TwigTemplate_4ff4e0fb3d9e58fb9c121d08c34577f7 extends Template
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
<header class=\"apicStickyHeader section-header\">
  <div class=\"sandbox-top-strip\">
    <!-- LEFT -->
    <div class=\"sandbox-logo\">
    <a href=\"/home\">  <img src=\"/devcustportal/portal/sites/devcustportal.portal.developer.pronteff.com/files/inline-images/CSB Main Logo_CSB Bank_Primary Logo (1).jpg\" alt=\"CSB Bank\"></a>
    </div>

    <!-- CENTER -->
    <div class=\"sandbox-title\">
      Welcome to the <strong>CSB API Hub Platform</strong> <span> - Where Innovation Meets Imagination </span>
    </div>

    <!-- RIGHT -->
   ";
        // line 120
        yield "   <div class=\"strip-btn\">Uat-External</div>

  </div>
  <div class=\"fixed-header img-header\" style=\"justify-content: flex-end;\">
    ";
        // line 125
        yield "    ";
        // line 126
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
        // line 143
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navigation", [], "any", false, false, true, 143), "html", null, true);
        yield "
          ";
        // line 144
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navigation_right", [], "any", false, false, true, 144), "html", null, true);
        yield "
      </div>


    </nav>

  </div>
</header>



";
        // line 156
        yield from $this->unwrap()->yieldBlock('main', $context, $blocks);
        // line 238
        yield "
";
        // line 240
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "collapse_left", [], "any", false, false, true, 240)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 241
            yield "  ";
            yield from $this->unwrap()->yieldBlock('collapse_left', $context, $blocks);
        }
        // line 245
        yield "
";
        // line 247
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "collapse_right", [], "any", false, false, true, 247)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 248
            yield "  ";
            yield from $this->unwrap()->yieldBlock('collapse_right', $context, $blocks);
        }
        // line 252
        yield "
";
        // line 253
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 253)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 254
            yield "  ";
            yield from $this->unwrap()->yieldBlock('footer', $context, $blocks);
        }
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["theme", "page", "content_attributes", "breadcrumb", "action_links"]);        yield from [];
    }

    // line 156
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_main(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 157
        yield "  <div role=\"main\" class=\"apicMainContent main-container ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["container"] ?? null), "html", null, true);
        yield " js-quickedit-main-content\"  style=\"
    background: linear-gradient(135deg, #03071e, #023e8a, #0077b6);\">
    <div class=\"row\">

      ";
        // line 162
        yield "      ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "topbar", [], "any", false, false, true, 162)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 163
            yield "        ";
            yield from $this->unwrap()->yieldBlock('topbar', $context, $blocks);
            // line 168
            yield "      ";
        }
        // line 169
        yield "
      ";
        // line 171
        yield "      ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 171)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 172
            yield "        ";
            yield from $this->unwrap()->yieldBlock('sidebar_first', $context, $blocks);
            // line 179
            yield "      ";
        }
        // line 180
        yield "
      ";
        // line 182
        yield "      ";
        $context["content_classes"] = [(((CoreExtension::getAttribute($this->env, $this->source,         // line 183
($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 183) && CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 183))) ? ("col-sm-6") : ("")), (((CoreExtension::getAttribute($this->env, $this->source,         // line 184
($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 184) && Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 184)))) ? ("col-sm-10") : ("")), (((CoreExtension::getAttribute($this->env, $this->source,         // line 185
($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 185) && Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 185)))) ? ("col-sm-10") : ("")), (((Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source,         // line 186
($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 186)) && Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 186)))) ? ("col-sm-12") : (""))];
        // line 188
        yield "      <section";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["content_attributes"] ?? null), "addClass", [($context["content_classes"] ?? null)], "method", false, false, true, 188), "html", null, true);
        yield " aria-label=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Main content"));
        yield "\">

        ";
        // line 191
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 191)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 192
            yield "          ";
            yield from $this->unwrap()->yieldBlock('highlighted', $context, $blocks);
            // line 195
            yield "        ";
        }
        // line 196
        yield "
        ";
        // line 198
        yield "        ";
        if ((($tmp = ($context["breadcrumb"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 199
            yield "          ";
            yield from $this->unwrap()->yieldBlock('breadcrumb', $context, $blocks);
            // line 202
            yield "        ";
        }
        // line 203
        yield "
        ";
        // line 205
        yield "        ";
        if ((($tmp = ($context["action_links"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 206
            yield "          ";
            yield from $this->unwrap()->yieldBlock('action_links', $context, $blocks);
            // line 209
            yield "        ";
        }
        // line 210
        yield "
        ";
        // line 212
        yield "        ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "help", [], "any", false, false, true, 212)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 213
            yield "          ";
            yield from $this->unwrap()->yieldBlock('help', $context, $blocks);
            // line 216
            yield "        ";
        }
        // line 217
        yield "
        ";
        // line 219
        yield "         <h1 style=\"color: white; text-align: center; font-weight: 600; font-size: 2.5rem; margin-bottom: 10px; text-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);\">Content Filter</h1>
        <p style=\"color: rgba(255, 255, 255, 0.9); text-align: center; font-size: 1.1rem; margin-bottom: 30px;\">Use the filters below to find exactly what you're looking for</p>
        ";
        // line 221
        yield from $this->unwrap()->yieldBlock('content', $context, $blocks);
        // line 225
        yield "      </section>

      ";
        // line 228
        yield "      ";
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 228)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 229
            yield "        ";
            yield from $this->unwrap()->yieldBlock('sidebar_second', $context, $blocks);
            // line 234
            yield "      ";
        }
        // line 235
        yield "    </div>
  </div>
";
        yield from [];
    }

    // line 163
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_topbar(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 164
        yield "          <div class=\"col-sm-12\">
            ";
        // line 165
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "topbar", [], "any", false, false, true, 165), "html", null, true);
        yield "
          </div>
        ";
        yield from [];
    }

    // line 172
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_sidebar_first(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 173
        yield "          <aside class=\"col-sm-2\" role=\"complementary\">
            <div class=\"side-leftMenu\">
                ";
        // line 175
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_first", [], "any", false, false, true, 175), "html", null, true);
        yield "
            </div>    
          </aside>
        ";
        yield from [];
    }

    // line 192
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_highlighted(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 193
        yield "            <div class=\"highlighted\">";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "highlighted", [], "any", false, false, true, 193), "html", null, true);
        yield "</div>
          ";
        yield from [];
    }

    // line 199
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_breadcrumb(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 200
        yield "            ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["breadcrumb"] ?? null), "html", null, true);
        yield "
          ";
        yield from [];
    }

    // line 206
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_action_links(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 207
        yield "            <ul class=\"action-links\">";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["action_links"] ?? null), "html", null, true);
        yield "</ul>
          ";
        yield from [];
    }

    // line 213
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_help(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 214
        yield "            ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "help", [], "any", false, false, true, 214), "html", null, true);
        yield "
          ";
        yield from [];
    }

    // line 221
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_content(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 222
        yield "          <a id=\"main-content\"></a>
          ";
        // line 223
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 223), "html", null, true);
        yield "
        ";
        yield from [];
    }

    // line 229
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_sidebar_second(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 230
        yield "          <aside class=\"col-sm-2\" role=\"complementary\">
            ";
        // line 231
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "sidebar_second", [], "any", false, false, true, 231), "html", null, true);
        yield "
          </aside>
        ";
        yield from [];
    }

    // line 241
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_collapse_left(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 242
        yield "    ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "collapse_left", [], "any", false, false, true, 242), "html", null, true);
        yield "
  ";
        yield from [];
    }

    // line 248
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_collapse_right(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 249
        yield "    ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "collapse_right", [], "any", false, false, true, 249), "html", null, true);
        yield "
  ";
        yield from [];
    }

    // line 254
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_footer(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 255
        yield "    <footer class=\"footer ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["container"] ?? null), "html", null, true);
        yield "\" role=\"contentinfo\">
      ";
        // line 256
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer", [], "any", false, false, true, 256), "html", null, true);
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
        return "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/page--search--content.html.twig";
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
        return array (  462 => 256,  457 => 255,  450 => 254,  442 => 249,  435 => 248,  427 => 242,  420 => 241,  412 => 231,  409 => 230,  402 => 229,  395 => 223,  392 => 222,  385 => 221,  377 => 214,  370 => 213,  362 => 207,  355 => 206,  347 => 200,  340 => 199,  332 => 193,  325 => 192,  316 => 175,  312 => 173,  305 => 172,  297 => 165,  294 => 164,  287 => 163,  280 => 235,  277 => 234,  274 => 229,  271 => 228,  267 => 225,  265 => 221,  261 => 219,  258 => 217,  255 => 216,  252 => 213,  249 => 212,  246 => 210,  243 => 209,  240 => 206,  237 => 205,  234 => 203,  231 => 202,  228 => 199,  225 => 198,  222 => 196,  219 => 195,  216 => 192,  213 => 191,  205 => 188,  203 => 186,  202 => 185,  201 => 184,  200 => 183,  198 => 182,  195 => 180,  192 => 179,  189 => 172,  186 => 171,  183 => 169,  180 => 168,  177 => 163,  174 => 162,  166 => 157,  159 => 156,  151 => 254,  149 => 253,  146 => 252,  142 => 248,  140 => 247,  137 => 245,  133 => 241,  131 => 240,  128 => 238,  126 => 156,  112 => 144,  108 => 143,  89 => 126,  87 => 125,  81 => 120,  65 => 93,  63 => 65,  61 => 64,  58 => 61,  56 => 59,);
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

<header class=\"apicStickyHeader section-header\">
  <div class=\"sandbox-top-strip\">
    <!-- LEFT -->
    <div class=\"sandbox-logo\">
    <a href=\"/home\">  <img src=\"/devcustportal/portal/sites/devcustportal.portal.developer.pronteff.com/files/inline-images/CSB Main Logo_CSB Bank_Primary Logo (1).jpg\" alt=\"CSB Bank\"></a>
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
   <div class=\"strip-btn\">Uat-External</div>

  </div>
  <div class=\"fixed-header img-header\" style=\"justify-content: flex-end;\">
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
  <div role=\"main\" class=\"apicMainContent main-container {{ container }} js-quickedit-main-content\"  style=\"
    background: linear-gradient(135deg, #03071e, #023e8a, #0077b6);\">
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
         <h1 style=\"color: white; text-align: center; font-weight: 600; font-size: 2.5rem; margin-bottom: 10px; text-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);\">Content Filter</h1>
        <p style=\"color: rgba(255, 255, 255, 0.9); text-align: center; font-size: 1.1rem; margin-bottom: 30px;\">Use the filters below to find exactly what you're looking for</p>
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
", "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/page--search--content.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\sites\\devcustportal.portal.developer.pronteff.com\\themes\\csb_custom_theme\\templates\\page--search--content.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 59, "block" => 156, "if" => 240];
        static $filters = ["escape" => 143, "t" => 188];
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
