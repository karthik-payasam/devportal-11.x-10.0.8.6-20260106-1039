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

/* sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/menu--csb-new-footer.html.twig */
class __TwigTemplate_dafd7e1f8e8558b67c766b7451556659 extends Template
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
        // line 1
        yield "<div class=\"footer-cta\">
    <div class=\"footer-cta-text\">
      <h3>Integrate CSB Banking APIs</h3>
      <p>Access Environment &amp; documentation to start building.</p>
    </div>
    <div>
      <a href=\"/devcustportal/portal/product\" class=\"cta-btn\">Get API Access →</a>
    </div>
  </div>
<div class=\"footer-grid\">

  <!-- Logo Column -->
  <div class=\"footer-col footer-logo\">
    <a href=\"";
        // line 14
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("<front>"));
        yield "\">
      <img src=\"/devcustportal/portal/sites/devcustportal.portal.developer.pronteff.com/files/inline-images/CSB Main Logo_CSB Bank_Primary Logo (1).jpg\" alt=\"CSB Bank Logo\">
    </a>
    <p>
      Secure and scalable API platform for fintech and enterprise integrations.
    </p>
  </div>

  ";
        // line 23
        yield "  ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 24
            yield "
    ";
            // line 26
            yield "    ";
            if (!CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 26), ["Privacy Policy", "Contact Us", "Terms and Conditions"])) {
                // line 27
                yield "
      ";
                // line 28
                $context["column_classes"] = ["footer-col"];
                // line 29
                yield "
      ";
                // line 30
                if ((Twig\Extension\CoreExtension::trim(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 30)) == "Products")) {
                    // line 31
                    yield "        ";
                    $context["column_classes"] = Twig\Extension\CoreExtension::merge(($context["column_classes"] ?? null), ["footer-products"]);
                    // line 32
                    yield "      ";
                } elseif ((Twig\Extension\CoreExtension::trim(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 32)) == "Let's Get Started")) {
                    // line 33
                    yield "        ";
                    $context["column_classes"] = Twig\Extension\CoreExtension::merge(($context["column_classes"] ?? null), ["footer-developers"]);
                    // line 34
                    yield "      ";
                } elseif ((Twig\Extension\CoreExtension::trim(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 34)) == "Getting Help & Community")) {
                    // line 35
                    yield "        ";
                    $context["column_classes"] = Twig\Extension\CoreExtension::merge(($context["column_classes"] ?? null), ["footer-support"]);
                    // line 36
                    yield "      ";
                }
                // line 37
                yield "
      <div";
                // line 38
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "attributes", [], "any", false, false, true, 38), "addClass", [($context["column_classes"] ?? null)], "method", false, false, true, 38), "html", null, true);
                yield ">

        <h4>";
                // line 40
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 40), "html", null, true);
                yield "</h4>

        ";
                // line 42
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 42)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 43
                    yield "          <ul>
            ";
                    // line 44
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "below", [], "any", false, false, true, 44));
                    foreach ($context['_seq'] as $context["_key"] => $context["sub_item"]) {
                        // line 45
                        yield "              <li>
                <a href=\"";
                        // line 46
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["sub_item"], "url", [], "any", false, false, true, 46), "html", null, true);
                        yield "\">
                  ";
                        // line 47
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["sub_item"], "title", [], "any", false, false, true, 47), "html", null, true);
                        yield "
                </a>
              </li>
            ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['sub_item'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 51
                    yield "          </ul>
        ";
                }
                // line 53
                yield "
      </div>

    ";
            }
            // line 57
            yield "
  ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 59
        yield "
</div>

<hr>

<div class=\"footer-bottom\">
  <div>
    &copy; ";
        // line 66
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Twig\Extension\CoreExtension']->formatDate("now", "Y"), "html", null, true);
        yield " CSB Bank. All Rights Reserved.
  </div>

  <div class=\"footer-links\">
    <ul>
      ";
        // line 71
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["items"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["item"]) {
            // line 72
            yield "        ";
            if (CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 72), ["Privacy Policy", "Contact Us", "Terms and Conditions"])) {
                // line 73
                yield "          <li>
            <a href=\"";
                // line 74
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "url", [], "any", false, false, true, 74), "html", null, true);
                yield "\">
              ";
                // line 75
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["item"], "title", [], "any", false, false, true, 75), "html", null, true);
                yield "
            </a>
          </li>
        ";
            }
            // line 79
            yield "      ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['item'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 80
        yield "    </ul>
  </div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["items"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/menu--csb-new-footer.html.twig";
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
        return array (  209 => 80,  203 => 79,  196 => 75,  192 => 74,  189 => 73,  186 => 72,  182 => 71,  174 => 66,  165 => 59,  158 => 57,  152 => 53,  148 => 51,  138 => 47,  134 => 46,  131 => 45,  127 => 44,  124 => 43,  122 => 42,  117 => 40,  112 => 38,  109 => 37,  106 => 36,  103 => 35,  100 => 34,  97 => 33,  94 => 32,  91 => 31,  89 => 30,  86 => 29,  84 => 28,  81 => 27,  78 => 26,  75 => 24,  70 => 23,  59 => 14,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<div class=\"footer-cta\">
    <div class=\"footer-cta-text\">
      <h3>Integrate CSB Banking APIs</h3>
      <p>Access Environment &amp; documentation to start building.</p>
    </div>
    <div>
      <a href=\"/devcustportal/portal/product\" class=\"cta-btn\">Get API Access →</a>
    </div>
  </div>
<div class=\"footer-grid\">

  <!-- Logo Column -->
  <div class=\"footer-col footer-logo\">
    <a href=\"{{ path('<front>') }}\">
      <img src=\"/devcustportal/portal/sites/devcustportal.portal.developer.pronteff.com/files/inline-images/CSB Main Logo_CSB Bank_Primary Logo (1).jpg\" alt=\"CSB Bank Logo\">
    </a>
    <p>
      Secure and scalable API platform for fintech and enterprise integrations.
    </p>
  </div>

  {# MAIN FOOTER COLUMNS #}
  {% for item in items %}

    {# Skip bottom links #}
    {% if item.title not in ['Privacy Policy', 'Contact Us', 'Terms and Conditions'] %}

      {% set column_classes = ['footer-col'] %}

      {% if item.title|trim == 'Products' %}
        {% set column_classes = column_classes|merge(['footer-products']) %}
      {% elseif item.title|trim == \"Let's Get Started\" %}
        {% set column_classes = column_classes|merge(['footer-developers']) %}
      {% elseif item.title|trim == 'Getting Help & Community' %}
        {% set column_classes = column_classes|merge(['footer-support']) %}
      {% endif %}

      <div{{ item.attributes.addClass(column_classes) }}>

        <h4>{{ item.title }}</h4>

        {% if item.below %}
          <ul>
            {% for sub_item in item.below %}
              <li>
                <a href=\"{{ sub_item.url }}\">
                  {{ sub_item.title }}
                </a>
              </li>
            {% endfor %}
          </ul>
        {% endif %}

      </div>

    {% endif %}

  {% endfor %}

</div>

<hr>

<div class=\"footer-bottom\">
  <div>
    &copy; {{ \"now\"|date(\"Y\") }} CSB Bank. All Rights Reserved.
  </div>

  <div class=\"footer-links\">
    <ul>
      {% for item in items %}
        {% if item.title in ['Privacy Policy', 'Contact Us', 'Terms and Conditions'] %}
          <li>
            <a href=\"{{ item.url }}\">
              {{ item.title }}
            </a>
          </li>
        {% endif %}
      {% endfor %}
    </ul>
  </div>
</div>
", "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/menu--csb-new-footer.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\sites\\devcustportal.portal.developer.pronteff.com\\themes\\csb_custom_theme\\templates\\menu--csb-new-footer.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["for" => 23, "if" => 26, "set" => 28];
        static $filters = ["trim" => 30, "merge" => 31, "escape" => 38, "date" => 66];
        static $functions = ["path" => 14];

        try {
            $this->sandbox->checkSecurity(
                ['for', 'if', 'set'],
                ['trim', 'merge', 'escape', 'date'],
                ['path'],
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
