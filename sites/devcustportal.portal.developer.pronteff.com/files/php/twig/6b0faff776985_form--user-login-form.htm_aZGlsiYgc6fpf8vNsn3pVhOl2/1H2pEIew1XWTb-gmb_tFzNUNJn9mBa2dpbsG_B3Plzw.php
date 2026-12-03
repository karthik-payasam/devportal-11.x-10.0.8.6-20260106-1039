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

/* sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/form--user-login-form.html.twig */
class __TwigTemplate_164435563da8c346fa6007365eb43477 extends Template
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
        $context["ur_count_class"] = (((($tmp = ($context["user_registry_count"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (("ur-count-" . ($context["user_registry_count"] ?? null))) : (""));
        // line 2
        $context["ur_managed_class"] = (((($tmp = ($context["user_managed_registry_present"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ("ur-managed-true") : ("ur-managed-false"));
        // line 3
        $context["registry_url"] = (($_v0 = (($_v1 = ($context["element"] ?? null)) && is_array($_v1) || $_v1 instanceof ArrayAccess && in_array($_v1::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v1["#registry_url"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["element"] ?? null), "#registry_url", [], "array", false, false, true, 3))) && is_array($_v0) || $_v0 instanceof ArrayAccess && in_array($_v0::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v0["registry_url"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v2 = ($context["element"] ?? null)) && is_array($_v2) || $_v2 instanceof ArrayAccess && in_array($_v2::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v2["#registry_url"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["element"] ?? null), "#registry_url", [], "array", false, false, true, 3)), "registry_url", [], "array", false, false, true, 3));
        // line 4
        yield "    
    <div class=\"signinPage\">
        <div class=\"container\">
            <div class=\"sign-in\">
                <div class=\"sign-in__wrapper row\">
                    <div class=\"col-md-6 sign-in__left\">
                        <h3 class=\"sign-in__title\">
                            Sign In &amp; Enjoy access to all APIs
                        </h3>
                        <img class=\"img-fluid\"
                            src=\"/devcustportal/portal/sites/devcustportal.portal.developer.pronteff.com/files/inline-images/authentication-illustration-img.png\"
                            alt=\"\">
                    </div>
                    <div class=\"sign-in__form col-md-6 col-lg-5\">
                        <section class=\"col-sm-12\" aria-label=\"Main content\">


<div class='apic-user-form apic-user-form-login ";
        // line 21
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["ur_count_class"] ?? null), "html", null, true);
        yield " ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["ur_managed_class"] ?? null), "html", null, true);
        yield "'>
  <div class='apic-login-wrapper1'>
    <div class='apic-portal-title'>";
        // line 23
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["site_name"] ?? null), "html", null, true);
        yield "</div>
    <h3 class='apic-user-form-header'>";
        // line 24
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Sign in"));
        yield "</h3>
    ";
        // line 25
        if (((($_v3 = ($context["element"] ?? null)) && is_array($_v3) || $_v3 instanceof ArrayAccess && in_array($_v3::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v3["#message"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["element"] ?? null), "#message", [], "array", false, false, true, 25)) && (($_v4 = (($_v5 = ($context["element"] ?? null)) && is_array($_v5) || $_v5 instanceof ArrayAccess && in_array($_v5::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v5["#message"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["element"] ?? null), "#message", [], "array", false, false, true, 25))) && is_array($_v4) || $_v4 instanceof ArrayAccess && in_array($_v4::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v4["message"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v6 = ($context["element"] ?? null)) && is_array($_v6) || $_v6 instanceof ArrayAccess && in_array($_v6::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v6["#message"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["element"] ?? null), "#message", [], "array", false, false, true, 25)), "message", [], "array", false, false, true, 25)))) {
            // line 26
            yield "      <div class='apic-user-form-text'>";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v7 = (($_v8 = ($context["element"] ?? null)) && is_array($_v8) || $_v8 instanceof ArrayAccess && in_array($_v8::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v8["#message"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["element"] ?? null), "#message", [], "array", false, false, true, 26))) && is_array($_v7) || $_v7 instanceof ArrayAccess && in_array($_v7::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v7["message"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v9 = ($context["element"] ?? null)) && is_array($_v9) || $_v9 instanceof ArrayAccess && in_array($_v9::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v9["#message"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["element"] ?? null), "#message", [], "array", false, false, true, 26)), "message", [], "array", false, false, true, 26)), "html", null, true);
            yield "</div>
    ";
        }
        // line 28
        yield "    <form";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["attributes"] ?? null), "html", null, true);
        yield ">
      <div class='apic-user-form-wrapper'>
        ";
        // line 30
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["children"] ?? null), "html", null, true);
        yield "
      </div>
    </form>
    <div class='apic-user-form-footer'>
      <div class='apic-user-forgot-password'>
        <a href=\" ";
        // line 35
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getPath("user.pass", ["registry_url" => ($context["registry_url"] ?? null)]), "html", null, true);
        yield " \">
          ";
        // line 36
        if ((($tmp = ($context["user_managed_registry_present"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 37
            yield "            ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Forgot password?"));
            yield "
          ";
        } elseif ((($tmp =  !        // line 38
($context["hide_admin_registry"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 39
            yield "            ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Forgot your 'admin' password?"));
            yield "
          ";
        }
        // line 41
        yield "        </a>
      </div>
      ";
        // line 43
        if ((($context["user_managed_registry_present"] ?? null) && ($context["enable_signup_link"] ?? null))) {
            // line 44
            yield "        <div class='apic-user-form-text'>
          ";
            // line 45
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Don't have an account?"));
            yield "
          <a href=\" ";
            // line 46
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar($this->extensions['Drupal\Core\Template\TwigExtension']->getPath("user.register"));
            yield " \">
            ";
            // line 47
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("Sign up"));
            yield "
          </a>
        </div>
      ";
        }
        // line 51
        yield "    </div>
  </div>
</div>

                    </div>




                    </section>
                </div>
            </div>
        </div>
    </div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["user_registry_count", "user_managed_registry_present", "element", "site_name", "attributes", "children", "hide_admin_registry", "enable_signup_link"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/form--user-login-form.html.twig";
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
        return array (  149 => 51,  142 => 47,  138 => 46,  134 => 45,  131 => 44,  129 => 43,  125 => 41,  119 => 39,  117 => 38,  112 => 37,  110 => 36,  106 => 35,  98 => 30,  92 => 28,  86 => 26,  84 => 25,  80 => 24,  76 => 23,  69 => 21,  50 => 4,  48 => 3,  46 => 2,  44 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% set ur_count_class = user_registry_count ? 'ur-count-' ~ user_registry_count %}
{% set ur_managed_class = user_managed_registry_present ? 'ur-managed-true' : 'ur-managed-false' %}
{% set registry_url = element['#registry_url']['registry_url'] %}
    
    <div class=\"signinPage\">
        <div class=\"container\">
            <div class=\"sign-in\">
                <div class=\"sign-in__wrapper row\">
                    <div class=\"col-md-6 sign-in__left\">
                        <h3 class=\"sign-in__title\">
                            Sign In &amp; Enjoy access to all APIs
                        </h3>
                        <img class=\"img-fluid\"
                            src=\"/devcustportal/portal/sites/devcustportal.portal.developer.pronteff.com/files/inline-images/authentication-illustration-img.png\"
                            alt=\"\">
                    </div>
                    <div class=\"sign-in__form col-md-6 col-lg-5\">
                        <section class=\"col-sm-12\" aria-label=\"Main content\">


<div class='apic-user-form apic-user-form-login {{ ur_count_class }} {{ ur_managed_class }}'>
  <div class='apic-login-wrapper1'>
    <div class='apic-portal-title'>{{ site_name }}</div>
    <h3 class='apic-user-form-header'>{{ 'Sign in'|t }}</h3>
    {% if element['#message'] and element['#message']['message'] %}
      <div class='apic-user-form-text'>{{ element['#message']['message'] }}</div>
    {% endif %}
    <form{{ attributes }}>
      <div class='apic-user-form-wrapper'>
        {{ children }}
      </div>
    </form>
    <div class='apic-user-form-footer'>
      <div class='apic-user-forgot-password'>
        <a href=\" {{ path('user.pass', {'registry_url':registry_url} ) }} \">
          {% if user_managed_registry_present %}
            {{ 'Forgot password?'|t }}
          {% elseif not hide_admin_registry %}
            {{ 'Forgot your \\'admin\\' password?'|t }}
          {% endif %}
        </a>
      </div>
      {% if user_managed_registry_present and enable_signup_link %}
        <div class='apic-user-form-text'>
          {{ 'Don\\'t have an account?'|t }}
          <a href=\" {{ path('user.register') }} \">
            {{ 'Sign up'|t }}
          </a>
        </div>
      {% endif %}
    </div>
  </div>
</div>

                    </div>




                    </section>
                </div>
            </div>
        </div>
    </div>
", "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/form--user-login-form.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\sites\\devcustportal.portal.developer.pronteff.com\\themes\\csb_custom_theme\\templates\\form--user-login-form.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 1, "if" => 25];
        static $filters = ["escape" => 21, "t" => 24];
        static $functions = ["path" => 35];

        try {
            $this->sandbox->checkSecurity(
                ['set', 'if'],
                ['escape', 't'],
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
