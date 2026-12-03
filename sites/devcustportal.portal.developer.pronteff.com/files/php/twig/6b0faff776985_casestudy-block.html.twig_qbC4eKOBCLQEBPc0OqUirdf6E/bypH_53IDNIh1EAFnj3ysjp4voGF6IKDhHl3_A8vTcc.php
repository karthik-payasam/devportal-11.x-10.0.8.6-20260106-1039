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

/* modules/case_study/templates/casestudy-block.html.twig */
class __TwigTemplate_5a8b1babca9ddb8bdb1bca72fa1b1c76 extends Template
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
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), ($context["caseStudies"] ?? null)) > 0)) {
            // line 10
            yield "  <div class=\"featuredCaseStudies featuredCaseStudiesBlockWrapper\">
    <div class=\"featuredCaseStudiesBlockHeader\">
      <h3>";
            // line 12
            yield t("Case studies", array());
            yield "</h3>
      <a href=\"";
            // line 13
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("view.case_studies.page_1"));
            yield "\">";
            yield t("View all", array());
            yield "</a>
    </div>
      <div class=\"featuredCaseStudiesContainer\">
        ";
            // line 16
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["caseStudies"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["caseStudy"]) {
                // line 17
                yield "        <div class=\"featuredCaseStudiesNode bx--card\">
          <div class=\"apicCard apicCaseStudyCard caseStudyNodeID-";
                // line 18
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, \Drupal\Component\Utility\Html::getClass(CoreExtension::getAttribute($this->env, $this->source, $context["caseStudy"], "nid", [], "any", false, false, true, 18)), "html", null, true);
                yield "\">
            <div class=\"apicCardMain\">
              <div>
                ";
                // line 21
                if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["caseStudy"], "image", [], "any", false, false, true, 21)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 22
                    yield "                  <div class=\"apicCaseStudyImage\">
                    <img src=\"";
                    // line 23
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["caseStudy"], "image", [], "any", false, false, true, 23), "html", null, true);
                    yield "\" loading=\"lazy\" alt=";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["caseStudy"], "title", [], "any", false, false, true, 23), "html", null, true);
                    yield " class=\"img-responsive\" typeof=\"foaf:Image\" />
                  </div>
                ";
                } else {
                    // line 26
                    yield "                  <div class=\"apicCaseStudyImage\">
                    <img src=\"modules/case_study/images/case_study_placeholder.png\" loading=\"lazy\" alt=\"placeholder\" class=\"img-responsive\" typeof=\"foaf:Image\" />
                  </div>
                ";
                }
                // line 30
                yield "                <div class=\"apicCaseStudyTitle bx--about__title--name\">
                  <span>
                    ";
                // line 32
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["caseStudy"], "title", [], "any", false, false, true, 32), "html", null, true);
                yield "
                  </span>
                </div>
              </div>
              <div class=\"apicCaseStudyDesc apicFade\">
                ";
                // line 37
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["caseStudy"], "summary", [], "any", false, false, true, 37), "html", null, true);
                yield "
              </div>
              <a class=\"apicCaseStudyLink\" href=\"";
                // line 39
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getPath("entity.node.canonical", ["node" => CoreExtension::getAttribute($this->env, $this->source, $context["caseStudy"], "nid", [], "any", false, false, true, 39)]), "html", null, true);
                yield "\" rel=\"bookmark\">
                <svg width=\"16px\" height=\"14px\" viewBox=\"0 0 16 14\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" fill-rule=\"evenodd\"><polygon id=\"Shape\" points=\"12.6 6 0 6 0 8 12.7 8 7.7 12.7 9 14 16 7 9 0 7.7 1.3\"></polygon></svg>
              </a>
            </div>
          </div>
        </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['caseStudy'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 46
            yield "      </div>
    </div>
  </div>
";
        }
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["caseStudies"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/case_study/templates/casestudy-block.html.twig";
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
 * Default theme implementation for the caseStudy block
 *
 * @ingroup themeable
 */
#}
{% if caseStudies|length > 0 %}
  <div class=\"featuredCaseStudies featuredCaseStudiesBlockWrapper\">
    <div class=\"featuredCaseStudiesBlockHeader\">
      <h3>{% trans %}Case studies{% endtrans %}</h3>
      <a href=\"{{ path('view.case_studies.page_1') }}\">{% trans %}View all{% endtrans %}</a>
    </div>
      <div class=\"featuredCaseStudiesContainer\">
        {% for caseStudy in caseStudies %}
        <div class=\"featuredCaseStudiesNode bx--card\">
          <div class=\"apicCard apicCaseStudyCard caseStudyNodeID-{{ caseStudy.nid|clean_class }}\">
            <div class=\"apicCardMain\">
              <div>
                {% if caseStudy.image %}
                  <div class=\"apicCaseStudyImage\">
                    <img src=\"{{- caseStudy.image -}}\" loading=\"lazy\" alt={{ caseStudy.title }} class=\"img-responsive\" typeof=\"foaf:Image\" />
                  </div>
                {% else %}
                  <div class=\"apicCaseStudyImage\">
                    <img src=\"modules/case_study/images/case_study_placeholder.png\" loading=\"lazy\" alt=\"placeholder\" class=\"img-responsive\" typeof=\"foaf:Image\" />
                  </div>
                {% endif %}
                <div class=\"apicCaseStudyTitle bx--about__title--name\">
                  <span>
                    {{ caseStudy.title }}
                  </span>
                </div>
              </div>
              <div class=\"apicCaseStudyDesc apicFade\">
                {{ caseStudy.summary }}
              </div>
              <a class=\"apicCaseStudyLink\" href=\"{{- path('entity.node.canonical', {'node': caseStudy.nid}) -}}\" rel=\"bookmark\">
                <svg width=\"16px\" height=\"14px\" viewBox=\"0 0 16 14\" version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\" fill-rule=\"evenodd\"><polygon id=\"Shape\" points=\"12.6 6 0 6 0 8 12.7 8 7.7 12.7 9 14 16 7 9 0 7.7 1.3\"></polygon></svg>
              </a>
            </div>
          </div>
        </div>
        {% endfor %}
      </div>
    </div>
  </div>
{% endif %}", "modules/case_study/templates/casestudy-block.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\modules\\case_study\\templates\\casestudy-block.html.twig");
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
