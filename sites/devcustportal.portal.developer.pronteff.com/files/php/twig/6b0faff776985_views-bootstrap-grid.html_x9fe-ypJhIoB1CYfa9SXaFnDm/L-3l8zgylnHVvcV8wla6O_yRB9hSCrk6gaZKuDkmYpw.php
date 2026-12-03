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

/* modules/views_bootstrap/templates/views-bootstrap-grid.html.twig */
class __TwigTemplate_0333cda1df74d1cd0054e6a540648e88 extends Template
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
        // line 16
        $context["classes"] = ["views-view-grid", CoreExtension::getAttribute($this->env, $this->source,         // line 18
($context["options"] ?? null), "alignment", [], "any", false, false, true, 18)];
        // line 22
        $context["row_classes"] = ["row"];
        // line 27
        $context["col_classes"] = ["col",         // line 29
($context["col_xs"] ?? null),         // line 30
($context["col_sm"] ?? null),         // line 31
($context["col_md"] ?? null),         // line 32
($context["col_lg"] ?? null)];
        // line 35
        if ((($tmp = ($context["title"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 36
            yield "  <h3>";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["title"] ?? null), "html", null, true);
            yield "</h3>
";
        }
        // line 38
        yield "<div id=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["id"] ?? null), "html", null, true);
        yield "\" ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["attributes"] ?? null), "addClass", [($context["classes"] ?? null)], "method", false, false, true, 38), "html", null, true);
        yield ">
  ";
        // line 39
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "alignment", [], "any", false, false, true, 39) == "horizontal")) {
            // line 40
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
                // line 41
                yield "      <div";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "attributes", [], "any", false, false, true, 41), "addClass", [($context["row_classes"] ?? null), (((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "row_class_default", [], "any", false, false, true, 41)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("row-" . CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 41))) : (""))], "method", false, false, true, 41), "html", null, true);
                yield ">
        ";
                // line 42
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["row"], "content", [], "any", false, false, true, 42));
                $context['loop'] = [
                  'parent' => $context['_parent'],
                  'index0' => 0,
                  'index'  => 1,
                  'first'  => true,
                ];
                if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                    $length = count($context['_seq']);
                    $context['loop']['revindex0'] = $length - 1;
                    $context['loop']['revindex'] = $length;
                    $context['loop']['length'] = $length;
                    $context['loop']['last'] = 1 === $length;
                }
                foreach ($context['_seq'] as $context["_key"] => $context["column"]) {
                    // line 43
                    yield "          <div";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["column"], "attributes", [], "any", false, false, true, 43), "addClass", [($context["col_classes"] ?? null), (((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "col_class_default", [], "any", false, false, true, 43)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("col-" . CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 43))) : (""))], "method", false, false, true, 43), "html", null, true);
                    yield ">
            ";
                    // line 44
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["column"], "content", [], "any", false, false, true, 44), "html", null, true);
                    yield "
          </div>
          ";
                    // line 46
                    if ((0 == CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 46) % CoreExtension::getAttribute($this->env, $this->source, ($context["sizes"] ?? null), "xs", [], "any", false, false, true, 46))) {
                        // line 47
                        yield "            <div class=\"clearfix visible-xs-block\"></div>
          ";
                    }
                    // line 49
                    yield "
          ";
                    // line 50
                    if ((0 == CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 50) % CoreExtension::getAttribute($this->env, $this->source, ($context["sizes"] ?? null), "sm", [], "any", false, false, true, 50))) {
                        // line 51
                        yield "            <div class=\"clearfix visible-sm-block\"></div>
          ";
                    }
                    // line 53
                    yield "
          ";
                    // line 54
                    if ((0 == CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 54) % CoreExtension::getAttribute($this->env, $this->source, ($context["sizes"] ?? null), "md", [], "any", false, false, true, 54))) {
                        // line 55
                        yield "            <div class=\"clearfix visible-md-block\"></div>
          ";
                    }
                    // line 57
                    yield "
          ";
                    // line 58
                    if ((0 == CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 58) % CoreExtension::getAttribute($this->env, $this->source, ($context["sizes"] ?? null), "lg", [], "any", false, false, true, 58))) {
                        // line 59
                        yield "            <div class=\"clearfix visible-lg-block\"></div>
          ";
                    }
                    // line 61
                    yield "        ";
                    ++$context['loop']['index0'];
                    ++$context['loop']['index'];
                    $context['loop']['first'] = false;
                    if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                        --$context['loop']['revindex0'];
                        --$context['loop']['revindex'];
                        $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                    }
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['column'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 62
                yield "      </div>
    ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['row'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 64
            yield "  ";
        } else {
            // line 65
            yield "    <div";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["row"] ?? null), "attributes", [], "any", false, false, true, 65), "addClass", [($context["row_classes"] ?? null), (((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "row_class_default", [], "any", false, false, true, 65)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("row-" . CoreExtension::getAttribute($this->env, $this->source, ($context["loop"] ?? null), "index", [], "any", false, false, true, 65))) : (""))], "method", false, false, true, 65), "html", null, true);
            yield ">
      ";
            // line 66
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["column"]) {
                // line 67
                yield "        <div";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["column"], "attributes", [], "any", false, false, true, 67), "addClass", [($context["col_classes"] ?? null), (((($tmp = CoreExtension::getAttribute($this->env, $this->source, ($context["options"] ?? null), "col_class_default", [], "any", false, false, true, 67)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("col-" . CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 67))) : (""))], "method", false, false, true, 67), "html", null, true);
                yield ">
          ";
                // line 68
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["column"], "content", [], "any", false, false, true, 68));
                foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
                    // line 69
                    yield "            ";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "content", [], "any", false, false, true, 69), "html", null, true);
                    yield "
          ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['row'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 71
                yield "        </div>
        ";
                // line 72
                if ((0 == CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 72) % CoreExtension::getAttribute($this->env, $this->source, ($context["sizes"] ?? null), "xs", [], "any", false, false, true, 72))) {
                    // line 73
                    yield "          <div class=\"clearfix visible-xs-block\"></div>
        ";
                }
                // line 75
                yield "
        ";
                // line 76
                if ((0 == CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 76) % CoreExtension::getAttribute($this->env, $this->source, ($context["sizes"] ?? null), "sm", [], "any", false, false, true, 76))) {
                    // line 77
                    yield "          <div class=\"clearfix visible-sm-block\"></div>
        ";
                }
                // line 79
                yield "
        ";
                // line 80
                if ((0 == CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 80) % CoreExtension::getAttribute($this->env, $this->source, ($context["sizes"] ?? null), "md", [], "any", false, false, true, 80))) {
                    // line 81
                    yield "          <div class=\"clearfix visible-md-block\"></div>
        ";
                }
                // line 83
                yield "
        ";
                // line 84
                if ((0 == CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 84) % CoreExtension::getAttribute($this->env, $this->source, ($context["sizes"] ?? null), "lg", [], "any", false, false, true, 84))) {
                    // line 85
                    yield "          <div class=\"clearfix visible-lg-block\"></div>
        ";
                }
                // line 87
                yield "      ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['column'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 88
            yield "    </div>
  ";
        }
        // line 90
        yield "</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["options", "col_xs", "col_sm", "col_md", "col_lg", "title", "id", "attributes", "items", "loop", "sizes"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/views_bootstrap/templates/views-bootstrap-grid.html.twig";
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
        return array (  281 => 90,  277 => 88,  263 => 87,  259 => 85,  257 => 84,  254 => 83,  250 => 81,  248 => 80,  245 => 79,  241 => 77,  239 => 76,  236 => 75,  232 => 73,  230 => 72,  227 => 71,  218 => 69,  214 => 68,  209 => 67,  192 => 66,  187 => 65,  184 => 64,  169 => 62,  155 => 61,  151 => 59,  149 => 58,  146 => 57,  142 => 55,  140 => 54,  137 => 53,  133 => 51,  131 => 50,  128 => 49,  124 => 47,  122 => 46,  117 => 44,  112 => 43,  95 => 42,  90 => 41,  72 => 40,  70 => 39,  63 => 38,  57 => 36,  55 => 35,  53 => 32,  52 => 31,  51 => 30,  50 => 29,  49 => 27,  47 => 22,  45 => 18,  44 => 16,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
/**
 * @file views-bootstrap-grid.html.twig
 * Default simple view template to display Bootstrap Grids.
 *
 *
 * - columns: Contains rows grouped by columns.
 * - rows: Contains a nested array of rows. Each row contains an array of
 *   columns.
 * - column_type: Contains a number (default Bootstrap grid system column type).
 *
 * @ingroup views_templates
 */
#}
{%
  set classes = [
  'views-view-grid',
  options.alignment,
]
%}
{%
  set row_classes = [
  'row',
]
%}
{%
  set col_classes = [
  'col',
  col_xs,
  col_sm,
  col_md,
  col_lg,
]
%}
{% if title %}
  <h3>{{ title }}</h3>
{% endif %}
<div id=\"{{ id }}\" {{ attributes.addClass(classes) }}>
  {% if options.alignment  == 'horizontal' %}
    {% for row in items %}
      <div{{ row.attributes.addClass(row_classes, options.row_class_default ? 'row-' ~ loop.index) }}>
        {% for column in row.content %}
          <div{{ column.attributes.addClass(col_classes, options.col_class_default ? 'col-' ~ loop.index) }}>
            {{ column.content }}
          </div>
          {% if loop.index is divisible by (sizes.xs) %}
            <div class=\"clearfix visible-xs-block\"></div>
          {% endif %}

          {% if loop.index is divisible by (sizes.sm) %}
            <div class=\"clearfix visible-sm-block\"></div>
          {% endif %}

          {% if loop.index is divisible by (sizes.md) %}
            <div class=\"clearfix visible-md-block\"></div>
          {% endif %}

          {% if loop.index is divisible by (sizes.lg) %}
            <div class=\"clearfix visible-lg-block\"></div>
          {% endif %}
        {% endfor %}
      </div>
    {% endfor %}
  {% else %}
    <div{{ row.attributes.addClass(row_classes, options.row_class_default ? 'row-' ~ loop.index) }}>
      {% for column in items %}
        <div{{ column.attributes.addClass(col_classes, options.col_class_default ? 'col-' ~ loop.index) }}>
          {% for row in column.content %}
            {{ row.content }}
          {% endfor %}
        </div>
        {% if loop.index is divisible by (sizes.xs) %}
          <div class=\"clearfix visible-xs-block\"></div>
        {% endif %}

        {% if loop.index is divisible by (sizes.sm) %}
          <div class=\"clearfix visible-sm-block\"></div>
        {% endif %}

        {% if loop.index is divisible by (sizes.md) %}
          <div class=\"clearfix visible-md-block\"></div>
        {% endif %}

        {% if loop.index is divisible by (sizes.lg) %}
          <div class=\"clearfix visible-lg-block\"></div>
        {% endif %}
      {% endfor %}
    </div>
  {% endif %}
</div>
", "modules/views_bootstrap/templates/views-bootstrap-grid.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\modules\\views_bootstrap\\templates\\views-bootstrap-grid.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 16, "if" => 35, "for" => 40];
        static $filters = ["escape" => 36];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                ['set', 'if', 'for'],
                ['escape'],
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
