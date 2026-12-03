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

/* sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/node/node--product--card.html.twig */
class __TwigTemplate_7d532ec98e5bb9b615a01b7a7f51fe82 extends Template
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
        $context["classes"] = ["node", ("node--id-" . CoreExtension::getAttribute($this->env, $this->source,         // line 11
($context["node"] ?? null), "id", [], "any", false, false, true, 11)), \Drupal\Component\Utility\Html::getClass(("node--type-" . CoreExtension::getAttribute($this->env, $this->source,         // line 12
($context["node"] ?? null), "bundle", [], "any", false, false, true, 12))), (((($tmp =         // line 13
($context["view_mode"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (\Drupal\Component\Utility\Html::getClass(("node--view-mode-" . ($context["view_mode"] ?? null)))) : ("")), "bx--card", \Drupal\Component\Utility\Html::getClass(("productNodeID-" . CoreExtension::getAttribute($this->env, $this->source,         // line 15
($context["node"] ?? null), "id", [], "any", false, false, true, 15))), \Drupal\Component\Utility\Html::getClass(("productTitle-" . CoreExtension::getAttribute($this->env, $this->source, (($_v0 = CoreExtension::getAttribute($this->env, $this->source,         // line 16
($context["node"] ?? null), "title", [], "any", false, false, true, 16)) && is_array($_v0) || $_v0 instanceof ArrayAccess && in_array($_v0::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v0[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "title", [], "any", false, false, true, 16), 0, [], "array", false, false, true, 16)), "value", [], "any", false, false, true, 16))), \Drupal\Component\Utility\Html::getClass(("productVersion-" . CoreExtension::getAttribute($this->env, $this->source, (($_v1 = (($_v2 = CoreExtension::getAttribute($this->env, $this->source,         // line 17
($context["content"] ?? null), "apic_version", [], "any", false, false, true, 17)) && is_array($_v2) || $_v2 instanceof ArrayAccess && in_array($_v2::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v2["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_version", [], "any", false, false, true, 17), "#items", [], "array", false, false, true, 17))) && is_array($_v1) || $_v1 instanceof ArrayAccess && in_array($_v1::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v1[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v3 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_version", [], "any", false, false, true, 17)) && is_array($_v3) || $_v3 instanceof ArrayAccess && in_array($_v3::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v3["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_version", [], "any", false, false, true, 17), "#items", [], "array", false, false, true, 17)), 0, [], "array", false, false, true, 17)), "value", [], "any", false, false, true, 17))), \Drupal\Component\Utility\Html::getClass(("productState-" . CoreExtension::getAttribute($this->env, $this->source, (($_v4 = (($_v5 = CoreExtension::getAttribute($this->env, $this->source,         // line 18
($context["content"] ?? null), "product_state", [], "any", false, false, true, 18)) && is_array($_v5) || $_v5 instanceof ArrayAccess && in_array($_v5::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v5["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "product_state", [], "any", false, false, true, 18), "#items", [], "array", false, false, true, 18))) && is_array($_v4) || $_v4 instanceof ArrayAccess && in_array($_v4::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v4[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v6 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "product_state", [], "any", false, false, true, 18)) && is_array($_v6) || $_v6 instanceof ArrayAccess && in_array($_v6::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v6["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "product_state", [], "any", false, false, true, 18), "#items", [], "array", false, false, true, 18)), 0, [], "array", false, false, true, 18)), "value", [], "any", false, false, true, 18)))];
        // line 22
        yield "<article id=\"node-";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "id", [], "any", false, false, true, 22), "html", null, true);
        yield "\" aria-label=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, (($_v7 = CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "title", [], "any", false, false, true, 22)) && is_array($_v7) || $_v7 instanceof ArrayAccess && in_array($_v7::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v7[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "title", [], "any", false, false, true, 22), 0, [], "array", false, false, true, 22)), "value", [], "any", false, false, true, 22), "html", null, true);
        yield "\">
";
        // line 23
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_pathalias", [], "any", false, true, true, 23), "#items", [], "array", false, true, true, 23), 0, [], "array", false, true, true, 23), "value", [], "any", true, true, true, 23) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (($_v8 = (($_v9 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_pathalias", [], "any", false, false, true, 23)) && is_array($_v9) || $_v9 instanceof ArrayAccess && in_array($_v9::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v9["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_pathalias", [], "any", false, false, true, 23), "#items", [], "array", false, false, true, 23))) && is_array($_v8) || $_v8 instanceof ArrayAccess && in_array($_v8::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v8[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v10 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_pathalias", [], "any", false, false, true, 23)) && is_array($_v10) || $_v10 instanceof ArrayAccess && in_array($_v10::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v10["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_pathalias", [], "any", false, false, true, 23), "#items", [], "array", false, false, true, 23)), 0, [], "array", false, false, true, 23)), "value", [], "any", false, false, true, 23)))) {
            // line 24
            yield "    ";
            $context["prodNode"] = CoreExtension::getAttribute($this->env, $this->source, (($_v11 = (($_v12 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_pathalias", [], "any", false, false, true, 24)) && is_array($_v12) || $_v12 instanceof ArrayAccess && in_array($_v12::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v12["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_pathalias", [], "any", false, false, true, 24), "#items", [], "array", false, false, true, 24))) && is_array($_v11) || $_v11 instanceof ArrayAccess && in_array($_v11::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v11[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v13 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_pathalias", [], "any", false, false, true, 24)) && is_array($_v13) || $_v13 instanceof ArrayAccess && in_array($_v13::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v13["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_pathalias", [], "any", false, false, true, 24), "#items", [], "array", false, false, true, 24)), 0, [], "array", false, false, true, 24)), "value", [], "any", false, false, true, 24);
            // line 25
            yield "  ";
        } else {
            // line 26
            yield "    ";
            $context["prodNode"] = CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "id", [], "any", false, false, true, 26);
            // line 27
            yield "  ";
        }
        // line 28
        yield "<div class=\"feature\">
   <div class=\"views-field views-field-nothing-1\">
      <span class=\"field-content\">
         <div class=\"productname_icon_wrapper\">
           ";
        // line 32
        if ((CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_image", [], "any", true, true, true, 32) &&  !Twig\Extension\CoreExtension::testEmpty(Twig\Extension\CoreExtension::trim($this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_image", [], "any", false, false, true, 32)))))) {
            // line 33
            yield "              ";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_image", [], "any", false, false, true, 33), "html", null, true);
            yield "
          ";
        } elseif ((($tmp =         // line 34
($context["showPlaceholders"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 35
            yield "              <img class=\"apicCardIcon\" src=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["placeholderUrl"] ?? null), "html", null, true);
            yield "\" alt=\"\"/>
          ";
        }
        // line 37
        yield "            <a href=\"";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getPath("product.view", ["prodNode" => ($context["prodNode"] ?? null)]), "html", null, true);
        yield "\" rel=\"bookmark\">
          <span id=\"node-";
        // line 38
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "id", [], "any", false, false, true, 38), "html", null, true);
        yield "-title\" class=\"apicProductName apicTruncate\" >";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["label"] ?? null), "html", null, true);
        yield "</span>
          ";
        // line 39
        if ((($tmp = ($context["showVersions"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 40
            yield "            <div class=\"apicProductCardVersion\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_version", [], "any", false, false, true, 40), "html", null, true);
            yield "</div>
          ";
        }
        // line 42
        yield "        </a>
         </div>
      </span>
   </div>
   <div class=\"views-field views-field-field-five-star\">
        <div class=\"apicProductRating\" role=\"form\"  aria-label=\"apic-product-rating-";
        // line 47
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["node"] ?? null), "id", [], "any", false, false, true, 47), "html", null, true);
        yield "\">
        ";
        // line 48
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_rating", [], "any", false, false, true, 48), "html", null, true);
        yield "
      </div>
   </div>
   <div class=\"views-field views-field-field-short-description\">
      <div class=\"field-content\">
          ";
        // line 53
        if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_summary", [], "any", false, true, true, 53), "#items", [], "array", false, true, true, 53), 0, [], "array", false, true, true, 53), "value", [], "any", true, true, true, 53) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (($_v14 = (($_v15 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_summary", [], "any", false, false, true, 53)) && is_array($_v15) || $_v15 instanceof ArrayAccess && in_array($_v15::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v15["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_summary", [], "any", false, false, true, 53), "#items", [], "array", false, false, true, 53))) && is_array($_v14) || $_v14 instanceof ArrayAccess && in_array($_v14::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v14[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v16 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_summary", [], "any", false, false, true, 53)) && is_array($_v16) || $_v16 instanceof ArrayAccess && in_array($_v16::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v16["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_summary", [], "any", false, false, true, 53), "#items", [], "array", false, false, true, 53)), 0, [], "array", false, false, true, 53)), "value", [], "any", false, false, true, 53)))) {
            // line 54
            yield "      <div class=\"apicProductDesc summary\"
           title=\"";
            // line 55
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, (($_v17 = (($_v18 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_summary", [], "any", false, false, true, 55)) && is_array($_v18) || $_v18 instanceof ArrayAccess && in_array($_v18::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v18["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_summary", [], "any", false, false, true, 55), "#items", [], "array", false, false, true, 55))) && is_array($_v17) || $_v17 instanceof ArrayAccess && in_array($_v17::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v17[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v19 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_summary", [], "any", false, false, true, 55)) && is_array($_v19) || $_v19 instanceof ArrayAccess && in_array($_v19::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v19["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_summary", [], "any", false, false, true, 55), "#items", [], "array", false, false, true, 55)), 0, [], "array", false, false, true, 55)), "value", [], "any", false, false, true, 55)), "html", null, true);
            yield "\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_summary", [], "any", false, false, true, 55), "html", null, true);
            yield "</div>
    ";
        } else {
            // line 57
            yield "      <div class=\"apicProductDesc\"
           title=\"";
            // line 58
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, Twig\Extension\CoreExtension::striptags(CoreExtension::getAttribute($this->env, $this->source, (($_v20 = (($_v21 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_description", [], "any", false, false, true, 58)) && is_array($_v21) || $_v21 instanceof ArrayAccess && in_array($_v21::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v21["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_description", [], "any", false, false, true, 58), "#items", [], "array", false, false, true, 58))) && is_array($_v20) || $_v20 instanceof ArrayAccess && in_array($_v20::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v20[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, (($_v22 = CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_description", [], "any", false, false, true, 58)) && is_array($_v22) || $_v22 instanceof ArrayAccess && in_array($_v22::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v22["#items"] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_description", [], "any", false, false, true, 58), "#items", [], "array", false, false, true, 58)), 0, [], "array", false, false, true, 58)), "value", [], "any", false, false, true, 58)), "html", null, true);
            yield "\">";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), "apic_description", [], "any", false, false, true, 58), "html", null, true);
            yield "</div>
    ";
        }
        // line 60
        yield "    ";
        if ((array_key_exists("custom_fields", $context) &&  !Twig\Extension\CoreExtension::testEmpty(($context["custom_fields"] ?? null)))) {
            // line 61
            yield "      <div class=\"customFields\">
        ";
            // line 62
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["custom_fields"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["custom_field"]) {
                // line 63
                yield "          <div class=\"";
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, \Drupal\Component\Utility\Html::getClass($context["custom_field"]), "html", null, true);
                yield "\">
            ";
                // line 64
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, (($_v23 = ($context["content"] ?? null)) && is_array($_v23) || $_v23 instanceof ArrayAccess && in_array($_v23::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v23[$context["custom_field"]] ?? null) : CoreExtension::getAttribute($this->env, $this->source, ($context["content"] ?? null), $context["custom_field"], [], "array", false, false, true, 64)), "html", null, true);
                yield "
          </div>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['custom_field'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 67
            yield "      </div>
    ";
        }
        // line 69
        yield "      </div>
   </div>
   <div class=\"views-field views-field-field-api-count\">
     <div class=\"apicApiCount\">
      ";
        // line 73
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["apiList"] ?? null));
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
        foreach ($context['_seq'] as $context["_key"] => $context["api"]) {
            // line 74
            yield "        ";
            if ((CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, true, 74) < 4)) {
                // line 75
                yield "          ";
                if ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, true, true, 75), "apic_pathalias", [], "any", false, true, true, 75), 0, [], "array", false, true, true, 75), "value", [], "any", true, true, true, 75) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, (($_v24 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 75), "apic_pathalias", [], "any", false, false, true, 75)) && is_array($_v24) || $_v24 instanceof ArrayAccess && in_array($_v24::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v24[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 75), "apic_pathalias", [], "any", false, false, true, 75), 0, [], "array", false, false, true, 75)), "value", [], "any", false, false, true, 75)))) {
                    // line 76
                    yield "            ";
                    $context["apiNode"] = CoreExtension::getAttribute($this->env, $this->source, (($_v25 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 76), "apic_pathalias", [], "any", false, false, true, 76)) && is_array($_v25) || $_v25 instanceof ArrayAccess && in_array($_v25::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v25[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 76), "apic_pathalias", [], "any", false, false, true, 76), 0, [], "array", false, false, true, 76)), "value", [], "any", false, false, true, 76);
                    // line 77
                    yield "          ";
                } else {
                    // line 78
                    yield "            ";
                    $context["apiNode"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 78), "id", [], "any", false, false, true, 78);
                    // line 79
                    yield "          ";
                }
                // line 80
                yield "          <div class=\"apicProductCardApi apicTruncate\" data-toggle=\"tooltip\" data-placement=\"bottom\"
               title=\"";
                // line 81
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, (($_v26 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 81), "title", [], "any", false, false, true, 81)) && is_array($_v26) || $_v26 instanceof ArrayAccess && in_array($_v26::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v26[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 81), "title", [], "any", false, false, true, 81), 0, [], "array", false, false, true, 81)), "value", [], "any", false, false, true, 81), "html", null, true);
                yield "\">
            <a href=\"";
                // line 82
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getPath("product.api", ["prodNode" => ($context["prodNode"] ?? null), "apiNode" => ($context["apiNode"] ?? null)]), "html", null, true);
                yield "\" rel=\"bookmark\">
              ";
                // line 83
                yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, (($_v27 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 83), "title", [], "any", false, false, true, 83)) && is_array($_v27) || $_v27 instanceof ArrayAccess && in_array($_v27::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v27[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 83), "title", [], "any", false, false, true, 83), 0, [], "array", false, false, true, 83)), "value", [], "any", false, false, true, 83), "html", null, true);
                yield "
              ";
                // line 84
                if ((($tmp = ($context["showVersions"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                    // line 85
                    yield "                <span class=\"apicProductApiVersion\">";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, (($_v28 = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 85), "apic_version", [], "any", false, false, true, 85)) && is_array($_v28) || $_v28 instanceof ArrayAccess && in_array($_v28::class, CoreExtension::ARRAY_LIKE_CLASSES, true) ? ($_v28[0] ?? null) : CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["api"], "node", [], "any", false, false, true, 85), "apic_version", [], "any", false, false, true, 85), 0, [], "array", false, false, true, 85)), "value", [], "any", false, false, true, 85), "html", null, true);
                    yield "</span>
              ";
                }
                // line 87
                yield "            </a>
          </div>
        ";
            }
            // line 90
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
        unset($context['_seq'], $context['_key'], $context['api'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 91
        yield "      ";
        if ((($context["apiCount"] ?? null) > 4)) {
            // line 92
            yield "        <div class=\"apicProductSeeAll\"><a href=\"";
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getPath("product.view", ["prodNode" => ($context["prodNode"] ?? null)]), "html", null, true);
            yield "\"
                                          rel=\"bookmark\">";
            // line 93
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("View all"));
            yield "</a></div>
      ";
        }
        // line 95
        yield "     </div>
   </div>
   <div class=\"views-field views-field-nothing-2\"><span class=\"field-content\"> 
      <a class=\"view-more\" href=\"";
        // line 98
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, $this->extensions['Drupal\Core\Template\TwigExtension']->getPath("product.view", ["prodNode" => ($context["prodNode"] ?? null)]), "html", null, true);
        yield "\"> View More</a>
      </span>
   </div>
</div>
</article> 
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["node", "view_mode", "content", "showPlaceholders", "placeholderUrl", "label", "showVersions", "custom_fields", "apiList", "loop", "apiCount"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/node/node--product--card.html.twig";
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
        return array (  284 => 98,  279 => 95,  274 => 93,  269 => 92,  266 => 91,  252 => 90,  247 => 87,  241 => 85,  239 => 84,  235 => 83,  231 => 82,  227 => 81,  224 => 80,  221 => 79,  218 => 78,  215 => 77,  212 => 76,  209 => 75,  206 => 74,  189 => 73,  183 => 69,  179 => 67,  170 => 64,  165 => 63,  161 => 62,  158 => 61,  155 => 60,  148 => 58,  145 => 57,  138 => 55,  135 => 54,  133 => 53,  125 => 48,  121 => 47,  114 => 42,  108 => 40,  106 => 39,  100 => 38,  95 => 37,  89 => 35,  87 => 34,  82 => 33,  80 => 32,  74 => 28,  71 => 27,  68 => 26,  65 => 25,  62 => 24,  60 => 23,  53 => 22,  51 => 18,  50 => 17,  49 => 16,  48 => 15,  47 => 13,  46 => 12,  45 => 11,  44 => 9,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
/**
 * @file
 * Default card theme implementation for products.
 *
 * @ingroup themeable
 */
#}
{%- set classes = [
  'node',
  'node--id-' ~ node.id,
  ('node--type-' ~ node.bundle)|clean_class,
  view_mode ? ('node--view-mode-' ~ view_mode)|clean_class,
  'bx--card',
  ('productNodeID-' ~ node.id)|clean_class,
  ('productTitle-' ~ node.title[0].value)|clean_class,
  ('productVersion-' ~ content.apic_version['#items'][0].value)|clean_class,
  ('productState-' ~ content.product_state['#items'][0].value)|clean_class
] -%}


<article id=\"node-{{ node.id }}\" aria-label=\"{{ node.title[0].value }}\">
{% if content.apic_pathalias['#items'][0].value is defined and content.apic_pathalias['#items'][0].value is not empty %}
    {% set prodNode = content.apic_pathalias['#items'][0].value %}
  {% else %}
    {% set prodNode = node.id %}
  {% endif %}
<div class=\"feature\">
   <div class=\"views-field views-field-nothing-1\">
      <span class=\"field-content\">
         <div class=\"productname_icon_wrapper\">
           {% if content.apic_image is defined and content.apic_image|render|trim is not empty %}
              {{ content.apic_image }}
          {% elseif showPlaceholders %}
              <img class=\"apicCardIcon\" src=\"{{- placeholderUrl -}}\" alt=\"\"/>
          {% endif %}
            <a href=\"{{- path('product.view', {'prodNode': prodNode}) -}}\" rel=\"bookmark\">
          <span id=\"node-{{ node.id }}-title\" class=\"apicProductName apicTruncate\" >{{- label -}}</span>
          {% if showVersions %}
            <div class=\"apicProductCardVersion\">{{- content.apic_version -}}</div>
          {% endif %}
        </a>
         </div>
      </span>
   </div>
   <div class=\"views-field views-field-field-five-star\">
        <div class=\"apicProductRating\" role=\"form\"  aria-label=\"apic-product-rating-{{ node.id }}\">
        {{ content.apic_rating }}
      </div>
   </div>
   <div class=\"views-field views-field-field-short-description\">
      <div class=\"field-content\">
          {% if content.apic_summary['#items'][0].value is defined and content.apic_summary['#items'][0].value is not empty %}
      <div class=\"apicProductDesc summary\"
           title=\"{{- content.apic_summary['#items'][0].value|striptags -}}\">{{ content.apic_summary }}</div>
    {% else %}
      <div class=\"apicProductDesc\"
           title=\"{{- content.apic_description['#items'][0].value|striptags -}}\">{{ content.apic_description }}</div>
    {% endif %}
    {% if custom_fields is defined and custom_fields is not empty %}
      <div class=\"customFields\">
        {% for custom_field in custom_fields %}
          <div class=\"{{ custom_field|clean_class }}\">
            {{ content[custom_field] }}
          </div>
        {% endfor %}
      </div>
    {% endif %}
      </div>
   </div>
   <div class=\"views-field views-field-field-api-count\">
     <div class=\"apicApiCount\">
      {% for api in apiList %}
        {% if loop.index < 4 %}
          {% if api.node.apic_pathalias[0].value is defined and api.node.apic_pathalias[0].value is not empty %}
            {% set apiNode = api.node.apic_pathalias[0].value %}
          {% else %}
            {% set apiNode = api.node.id %}
          {% endif %}
          <div class=\"apicProductCardApi apicTruncate\" data-toggle=\"tooltip\" data-placement=\"bottom\"
               title=\"{{- api.node.title[0].value -}}\">
            <a href=\"{{- path('product.api', {'prodNode': prodNode, 'apiNode': apiNode}) -}}\" rel=\"bookmark\">
              {{ api.node.title[0].value }}
              {% if showVersions %}
                <span class=\"apicProductApiVersion\">{{ api.node.apic_version[0].value }}</span>
              {% endif %}
            </a>
          </div>
        {% endif %}
      {% endfor %}
      {% if apiCount > 4 %}
        <div class=\"apicProductSeeAll\"><a href=\"{{- path('product.view', {'prodNode': prodNode}) -}}\"
                                          rel=\"bookmark\">{{ 'View all'|t }}</a></div>
      {% endif %}
     </div>
   </div>
   <div class=\"views-field views-field-nothing-2\"><span class=\"field-content\"> 
      <a class=\"view-more\" href=\"{{- path('product.view', {'prodNode': prodNode}) -}}\"> View More</a>
      </span>
   </div>
</div>
</article> 
", "sites/devcustportal.portal.developer.pronteff.com/themes/csb_custom_theme/templates/node/node--product--card.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\sites\\devcustportal.portal.developer.pronteff.com\\themes\\csb_custom_theme\\templates\\node\\node--product--card.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 9, "if" => 23, "for" => 62];
        static $filters = ["clean_class" => 12, "escape" => 22, "trim" => 32, "render" => 32, "striptags" => 55, "t" => 93];
        static $functions = ["path" => 37];

        try {
            $this->sandbox->checkSecurity(
                ['set', 'if', 'for'],
                ['clean_class', 'escape', 'trim', 'render', 'striptags', 't'],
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
