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

/* sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/menu--menu-bar.html.twig */
class __TwigTemplate_0ff4ac9daaa914f82cc42df13ac9f8c7 extends Template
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
        // line 9
        yield "
";
        // line 11
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->attachLibrary("connect_theme/custom"), "html", null, true);
        yield "

       <ul class=\"navbar-nav\" role=\"menu\" aria-labelledby=\"dropdownMenu\">
          ";
        // line 14
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 15
            yield "            ";
            $context["item_classes"] = ["nav-item", (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 15)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("dropdown") : (""))];
            // line 16
            yield "            ";
            $context["link_classes"] = ["nav-link", (((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 16)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("dropdown-toggle") : (""))];
            // line 17
            yield "
            <li";
            // line 18
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "attributes", [], "any", false, false, true, 18), "addClass", [($context["item_classes"] ?? null)], "method", false, false, true, 18), "html", null, true);
            yield ">
              <a href=\"";
            // line 19
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 19), "html", null, true);
            yield "\" class=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::join(($context["link_classes"] ?? null), " "), "html", null, true);
            yield "\" 
                 ";
            // line 20
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 20)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                yield " data-toggle=\"dropdown\" aria-expanded=\"false\" ";
            }
            yield ">
                          ";
            // line 22
            yield "             ";
            if ((is_string($_v0 = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 22)) && is_string($_v1 = "fa-") && str_starts_with($_v0, $_v1))) {
                // line 23
                yield "                    <a class =\"nav-link\" href=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 23), "html", null, true);
                yield "\"><i class=\"fas ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 23), "html", null, true);
                yield "\"></i></a>
         ";
            } else {
                // line 25
                yield "           ";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 25), "html", null, true);
                yield " ";
                // line 26
                yield "         ";
            }
            // line 27
            yield "                ";
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 27)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 28
                yield "                  <span class=\"caret\"></span>
                ";
            }
            // line 30
            yield "              </a>
            

              ";
            // line 33
            if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 33)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                // line 34
                yield "                <ul class=\"dropdown-menu\">
                  ";
                // line 35
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 35));
                foreach ($context['_seq'] as $context["_key"] => $context["sub_item"]) {
                    // line 36
                    yield "                    <li class=\"nav-item\">
                      <a class=\"nav-link\" href=\"";
                    // line 37
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["sub_item"], "url", [], "any", false, false, true, 37), "html", null, true);
                    yield "\">";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["sub_item"], "title", [], "any", false, false, true, 37), "html", null, true);
                    yield "</a>
                    </li>

                  ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['sub_item'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 41
                yield "                </ul>
              ";
            }
            // line 43
            yield "            </li>
          ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 45
        yield "        </ul>
    

";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["items"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/menu--menu-bar.html.twig";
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
        return array (  147 => 45,  140 => 43,  136 => 41,  124 => 37,  121 => 36,  117 => 35,  114 => 34,  112 => 33,  107 => 30,  103 => 28,  100 => 27,  97 => 26,  93 => 25,  85 => 23,  82 => 22,  76 => 20,  70 => 19,  66 => 18,  63 => 17,  60 => 16,  57 => 15,  53 => 14,  47 => 11,  44 => 9,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
/**
 * @file
 * Custom theme implementation for the navigation menu.
 *
 * This template renders a Bootstrap-style navigation menu with hover-based dropdowns.
 */
#}

{# Attach the CSS and JS library from connect_theme #}
{{ attach_library('connect_theme/custom') }}

       <ul class=\"navbar-nav\" role=\"menu\" aria-labelledby=\"dropdownMenu\">
          {% for item in items %}
            {% set item_classes = ['nav-item', item.below ? 'dropdown' : ''] %}
            {% set link_classes = ['nav-link', item.below ? 'dropdown-toggle' : ''] %}

            <li{{ item.attributes.addClass(item_classes) }}>
              <a href=\"{{ item.url }}\" class=\"{{ link_classes|join(' ') }}\" 
                 {% if item.below %} data-toggle=\"dropdown\" aria-expanded=\"false\" {% endif %}>
                          {# Check if the title contains \"fa-\" (FontAwesome icon) #}
             {% if item.title starts with 'fa-' %}
                    <a class =\"nav-link\" href=\"{{item.url}}\"><i class=\"fas {{item.title}}\"></i></a>
         {% else %}
           {{ item.title }} {# Render normal text #}
         {% endif %}
                {% if item.below %}
                  <span class=\"caret\"></span>
                {% endif %}
              </a>
            

              {% if item.below %}
                <ul class=\"dropdown-menu\">
                  {% for sub_item in item.below %}
                    <li class=\"nav-item\">
                      <a class=\"nav-link\" href=\"{{ sub_item.url }}\">{{ sub_item.title }}</a>
                    </li>

                  {% endfor %}
                </ul>
              {% endif %}
            </li>
          {% endfor %}
        </ul>
    

", "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/menu--menu-bar.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\sites\\devcustportal.portal.developer.pronteff.com\\themes\\csb_custom_theme\\templates\\menu--menu-bar.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["for" => 14, "set" => 15, "if" => 20];
        static $filters = ["escape" => 11, "join" => 19];
        static $functions = ["attach_library" => 11];

        try {
            $this->sandbox->checkSecurity(
                ['for', 'set', 'if'],
                ['escape', 'join'],
                ['attach_library'],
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
