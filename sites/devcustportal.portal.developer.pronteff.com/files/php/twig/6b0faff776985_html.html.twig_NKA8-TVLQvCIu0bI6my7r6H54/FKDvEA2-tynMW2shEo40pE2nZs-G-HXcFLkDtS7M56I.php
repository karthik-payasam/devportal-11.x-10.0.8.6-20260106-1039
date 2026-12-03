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

/* themes/connect_theme/templates/html.html.twig */
class __TwigTemplate_c3e8434f835784a093ebaaec8742d6f6 extends Template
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
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 47
        $context["body_classes"] = [(((($tmp =         // line 48
($context["logged_in"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("user-logged-in") : ("")), (((($tmp =  !        // line 49
($context["root_path"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("path-frontpage") : (("path-" . \Drupal\Component\Utility\Html::getClass(($context["root_path"] ?? null))))), (((($tmp =         // line 50
($context["current_path"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("context" . \Drupal\Component\Utility\Html::getClass(($context["current_path"] ?? null)))) : ("")), (((($tmp =         // line 51
($context["idpType"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("user-registry-" . \Drupal\Component\Utility\Html::getClass(($context["idpType"] ?? null)))) : ("")), (((($tmp =         // line 52
($context["node_type"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("page-node-type-" . \Drupal\Component\Utility\Html::getClass(($context["node_type"] ?? null)))) : ("")), (((($tmp =         // line 53
($context["db_offline"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("db-offline") : ("")), (((($tmp =         // line 54
($context["route_name"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("route-" . \Drupal\Component\Utility\Html::getClass(($context["route_name"] ?? null)))) : ("")), (((($tmp =         // line 55
($context["pass_reset_token"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("pass-reset") : ("")), (((($tmp = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,         // line 56
($context["theme"] ?? null), "settings", [], "any", false, false, true, 56), "navbar_position", [], "any", false, false, true, 56)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("navbar-is-" . CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["theme"] ?? null), "settings", [], "any", false, false, true, 56), "navbar_position", [], "any", false, false, true, 56))) : ("")), (((($tmp = CoreExtension::getAttribute($this->env, $this->source,         // line 57
($context["theme"] ?? null), "has_glyphicons", [], "any", false, false, true, 57)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("has-glyphicons") : ("")), (((($tmp =         // line 58
($context["user_registry_count"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("ur-count-" . ($context["user_registry_count"] ?? null))) : ("")), "bx--global-light-ui"];
        // line 61
        yield "<!DOCTYPE html>
<html ";
        // line 62
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["html_attributes"] ?? null), "html", null, true);
        yield ">
<head>
  <head-placeholder token=\"";
        // line 64
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(($context["placeholder_token"] ?? null));
        yield "\">
    <title>";
        // line 65
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->safeJoin($this->env, ($context["head_title"] ?? null), " | "));
        yield "</title>
    <css-placeholder token=\"";
        // line 66
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(($context["placeholder_token"] ?? null));
        yield "\">
      <js-placeholder token=\"";
        // line 67
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(($context["placeholder_token"] ?? null));
        yield "\">
        </head>
<body";
        // line 69
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["body_classes"] ?? null)], "method", false, false, true, 69), "html", null, true);
        yield ">
<div class=\"visually-hidden\" role=\"complementary\" aria-label=\"";
        // line 70
        yield t("Skip to main content", array());
        yield "\">
  <a href=\"#main-content\" class=\"visually-hidden focusable skip-link\">
    ";
        // line 72
        yield t("Skip to main content", array());
        // line 73
        yield "  </a>
</div>
";
        // line 75
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["page_top"] ?? null), "html", null, true);
        yield "
";
        // line 76
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["page"] ?? null), "html", null, true);
        yield "
";
        // line 77
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["page_bottom"] ?? null), "html", null, true);
        yield "
<js-bottom-placeholder token=\"";
        // line 78
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(($context["placeholder_token"] ?? null));
        yield "\">
</body>
</html>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["logged_in", "root_path", "current_path", "idpType", "node_type", "db_offline", "route_name", "pass_reset_token", "theme", "user_registry_count", "html_attributes", "placeholder_token", "head_title", "attributes", "page_top", "page", "page_bottom"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/connect_theme/templates/html.html.twig";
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
        return array (  109 => 78,  105 => 77,  101 => 76,  97 => 75,  93 => 73,  91 => 72,  86 => 70,  82 => 69,  77 => 67,  73 => 66,  69 => 65,  65 => 64,  60 => 62,  57 => 61,  55 => 58,  54 => 57,  53 => 56,  52 => 55,  51 => 54,  50 => 53,  49 => 52,  48 => 51,  47 => 50,  46 => 49,  45 => 48,  44 => 47,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
/**
 * @file
 * Default theme implementation to display the basic html structure of a single
 * Drupal page.
 *
 * Variables:
 * - \$css: An array of CSS files for the current page.
 * - \$language: (object) The language the site is being displayed in.
 *   \$language->language contains its textual representation.
 *   \$language->dir contains the language direction. It will either be 'ltr' or
 *   'rtl'.
 * - \$rdf_namespaces: All the RDF namespace prefixes used in the HTML document.
 * - \$grddl_profile: A GRDDL profile allowing agents to extract the RDF data.
 * - \$head_title: A modified version of the page title, for use in the TITLE
 *   tag.
 * - \$head_title_array: (array) An associative array containing the string parts
 *   that were used to generate the \$head_title variable, already prepared to be
 *   output as TITLE tag. The key/value pairs may contain one or more of the
 *   following, depending on conditions:
 *   - title: The title of the current page, if any.
 *   - name: The name of the site.
 *   - slogan: The slogan of the site, if any, and if there is no title.
 * - \$head: Markup for the HEAD section (including meta tags, keyword tags, and
 *   so on).
 * - \$styles: Style tags necessary to import all CSS files for the page.
 * - \$scripts: Script tags necessary to load the JavaScript files and settings
 *   for the page.
 * - \$page_top: Initial markup from any modules that have altered the
 *   page. This variable should always be output first, before all other dynamic
 *   content.
 * - \$page: The rendered page content.
 * - \$page_bottom: Final closing markup from any modules that have altered the
 *   page. This variable should always be output last, after all other dynamic
 *   content.
 * - \$classes String of classes that can be used to style contextually through
 *   CSS.
 *
 * @ingroup templates
 *
 * @see bootstrap_preprocess_html()
 * @see template_preprocess()
 * @see template_preprocess_html()
 * @see template_process()
 */
#}
{% set body_classes = [
logged_in ? 'user-logged-in',
not root_path ? 'path-frontpage' : 'path-' ~ root_path|clean_class,
current_path ? 'context' ~ current_path|clean_class,
idpType ? 'user-registry-' ~ idpType|clean_class,
node_type ? 'page-node-type-' ~ node_type|clean_class,
db_offline ? 'db-offline',
route_name ? 'route-' ~ route_name|clean_class,
pass_reset_token ? 'pass-reset',
theme.settings.navbar_position ? 'navbar-is-' ~ theme.settings.navbar_position,
theme.has_glyphicons ? 'has-glyphicons',
user_registry_count ? 'ur-count-' ~ user_registry_count,
'bx--global-light-ui'
] %}
<!DOCTYPE html>
<html {{ html_attributes }}>
<head>
  <head-placeholder token=\"{{ placeholder_token|raw }}\">
    <title>{{ head_title|safe_join(' | ') }}</title>
    <css-placeholder token=\"{{ placeholder_token|raw }}\">
      <js-placeholder token=\"{{ placeholder_token|raw }}\">
        </head>
<body{{ attributes.addClass(body_classes) }}>
<div class=\"visually-hidden\" role=\"complementary\" aria-label=\"{% trans %}Skip to main content{% endtrans %}\">
  <a href=\"#main-content\" class=\"visually-hidden focusable skip-link\">
    {% trans %}Skip to main content{% endtrans %}
  </a>
</div>
{{ page_top }}
{{ page }}
{{ page_bottom }}
<js-bottom-placeholder token=\"{{ placeholder_token|raw }}\">
</body>
</html>
", "themes/connect_theme/templates/html.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\themes\\connect_theme\\templates\\html.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 47, "trans" => 70];
        static $filters = ["clean_class" => 49, "escape" => 62, "raw" => 64, "safe_join" => 65];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                ['set', 'trans'],
                ['clean_class', 'escape', 'raw', 'safe_join'],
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
