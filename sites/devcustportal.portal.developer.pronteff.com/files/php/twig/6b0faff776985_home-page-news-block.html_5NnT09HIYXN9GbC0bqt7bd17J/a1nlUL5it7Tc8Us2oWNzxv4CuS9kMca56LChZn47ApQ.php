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

/* modules/ibm_apim/ibm_apic_news/templates/home-page-news-block.html.twig */
class __TwigTemplate_b7ca8beee6d9e3dbeea97b4d506ae72d extends Template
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
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["newsContainer"] ?? null)) > 0)) {
            // line 10
            yield "  <div class=\"featuredNews featuredNewsBlockWrapper\">
    <div class=\"featuredNewsBlockHeader\">
      <h3>";
            // line 12
            yield t("News", array());
            yield "</h3>
      <a href=\"";
            // line 13
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("view.news.page_1"));
            yield "\">";
            yield t("View all", array());
            yield "</a>
    </div>
    <div class=\"featuredNewsContainer\">
        ";
            // line 16
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["newsContainer"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["article"]) {
                // line 17
                yield "        <div class=\"featuredNewsNode bx--card\">
          <div class=\"apicCard apicNewsCard newsNodeID-";
                // line 18
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, \Drupal\Component\Utility\Html::getClass(CoreExtension::getAttribute($this->env, $this->source, $context["article"], "nid", [], "any", false, false, true, 18)), "html", null, true);
                yield "\">
            <div class=\"apicCardMain\">
              <div>
                ";
                // line 21
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["article"], "image", [], "any", false, false, true, 21)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 22
                    yield "                  <div class=\"apicNewsImage\">
                    <img src=\"";
                    // line 23
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["article"], "image", [], "any", false, false, true, 23), "html", null, true);
                    yield "\" loading=\"lazy\" alt=";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, true, 23), "html", null, true);
                    yield " class=\"img-responsive\" typeof=\"foaf:Image\" />
                  </div>
                ";
                } else {
                    // line 26
                    yield "                  <div class=\"apicNewsImage\">
                    <img src=\"modules/ibm_apim/ibm_apic_news/images/news_placeholder.png\" loading=\"lazy\" alt=\"placeholder\" class=\"img-responsive\" typeof=\"foaf:Image\" />
                  </div>
                ";
                }
                // line 30
                yield "                <div class=\"apicNewsTitle bx--about__title--name\">
                  <span>
                    ";
                // line 32
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["article"], "title", [], "any", false, false, true, 32), "html", null, true);
                yield "
                  </span>
                </div>
              </div>
              <div class=\"apicNewsDesc apicFade\">
                ";
                // line 37
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["article"], "summary", [], "any", false, false, true, 37), "html", null, true);
                yield "
              </div>
              <a class=\"apicNewsLink\" href=\"";
                // line 39
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getPath("entity.node.canonical", ["node" => CoreExtension::getAttribute($this->env, $this->source, $context["article"], "nid", [], "any", false, false, true, 39)]), "html", null, true);
                yield "\" rel=\"bookmark\">
                <svg width=\"16px\" height=\"14px\" viewBox=\"0 0 16 14\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" fill-rule=\"evenodd\"><polygon id=\"Shape\" points=\"12.6 6 0 6 0 8 12.7 8 7.7 12.7 9 14 16 7 9 0 7.7 1.3\"></polygon></svg>
              </a>
            </div>
          </div>
        </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['article'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 46
            yield "      </div>
    </div>
  </div>
";
        }
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["newsContainer"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/ibm_apim/ibm_apic_news/templates/home-page-news-block.html.twig";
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
        return array (  124 => 46,  111 => 39,  106 => 37,  98 => 32,  94 => 30,  88 => 26,  80 => 23,  77 => 22,  75 => 21,  69 => 18,  66 => 17,  62 => 16,  54 => 13,  50 => 12,  46 => 10,  44 => 9,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
/**
 * @file
 * Default theme implementation for the news block
 *
 * @ingroup themeable
 */
#}
{% if newsContainer|length > 0 %}
  <div class=\"featuredNews featuredNewsBlockWrapper\">
    <div class=\"featuredNewsBlockHeader\">
      <h3>{% trans %}News{% endtrans %}</h3>
      <a href=\"{{ path('view.news.page_1') }}\">{% trans %}View all{% endtrans %}</a>
    </div>
    <div class=\"featuredNewsContainer\">
        {% for article in newsContainer %}
        <div class=\"featuredNewsNode bx--card\">
          <div class=\"apicCard apicNewsCard newsNodeID-{{ article.nid|clean_class }}\">
            <div class=\"apicCardMain\">
              <div>
                {% if article.image %}
                  <div class=\"apicNewsImage\">
                    <img src=\"{{- article.image -}}\" loading=\"lazy\" alt={{ article.title }} class=\"img-responsive\" typeof=\"foaf:Image\" />
                  </div>
                {% else %}
                  <div class=\"apicNewsImage\">
                    <img src=\"modules/ibm_apim/ibm_apic_news/images/news_placeholder.png\" loading=\"lazy\" alt=\"placeholder\" class=\"img-responsive\" typeof=\"foaf:Image\" />
                  </div>
                {% endif %}
                <div class=\"apicNewsTitle bx--about__title--name\">
                  <span>
                    {{ article.title }}
                  </span>
                </div>
              </div>
              <div class=\"apicNewsDesc apicFade\">
                {{ article.summary }}
              </div>
              <a class=\"apicNewsLink\" href=\"{{- path('entity.node.canonical', {'node': article.nid}) -}}\" rel=\"bookmark\">
                <svg width=\"16px\" height=\"14px\" viewBox=\"0 0 16 14\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" fill-rule=\"evenodd\"><polygon id=\"Shape\" points=\"12.6 6 0 6 0 8 12.7 8 7.7 12.7 9 14 16 7 9 0 7.7 1.3\"></polygon></svg>
              </a>
            </div>
          </div>
        </div>
        {% endfor %}
      </div>
    </div>
  </div>
{% endif %}", "modules/ibm_apim/ibm_apic_news/templates/home-page-news-block.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\modules\\ibm_apim\\ibm_apic_news\\templates\\home-page-news-block.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 9, "trans" => 12, "for" => 16];
        static $filters = ["length" => 9, "escape" => 18, "clean_class" => 18];
        static $functions = ["path" => 13];

        try {
            $this->sandbox->checkSecurity(
                ['if', 'trans', 'for'],
                ['length', 'escape', 'clean_class'],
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
