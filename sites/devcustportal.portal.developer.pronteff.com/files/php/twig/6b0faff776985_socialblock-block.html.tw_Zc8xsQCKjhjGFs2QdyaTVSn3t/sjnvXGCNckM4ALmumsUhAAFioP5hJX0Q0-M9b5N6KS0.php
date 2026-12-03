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

/* modules/socialblock/templates/socialblock-block.html.twig */
class __TwigTemplate_049c5b293cabce054cca9d02cca7c24a extends Template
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
<div class=\"socialblockWrapper\">
  ";
        // line 11
        if ((array_key_exists("posts", $context) &&  !Twig\Extension\CoreExtension::testEmpty(($context["posts"] ?? null)))) {
            // line 12
            yield "    <div class=\"socialblock container\">
      ";
            // line 13
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(($context["posts"] ?? null));
            foreach ($context['_seq'] as $context["_key"] => $context["post"]) {
                // line 14
                yield "        ";
                if ((CoreExtension::getAttribute($this->env, $this->source, $context["post"], "type", [], "any", false, false, true, 14) == "tweet")) {
                    // line 15
                    yield "          <div class=\"socialblock card tweet\">
            <div class=\"tweet_info\">
              <div class=\"tweet_profile\">
                <img class=\"profile_image\" src=\"";
                    // line 18
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "profile_img", [], "any", false, false, true, 18), "html", null, true);
                    yield "\" alt>
                <div class=\"profile_name\">
                  ";
                    // line 20
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["post"], "isTwitter", [], "any", false, false, true, 20)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 21
                        yield "                    <a href=\"https://twitter.com/";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "handle", [], "any", false, false, true, 21), "html", null, true);
                        yield "\" target=\"_blank\" rel=\"noopener\" class=\"profile_name name twitter_handle\">@";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "handle", [], "any", false, false, true, 21), "html", null, true);
                        yield "</a>
                  ";
                    } elseif (( !CoreExtension::getAttribute($this->env, $this->source,                     // line 22
$context["post"], "isTwitter", [], "any", true, true, true, 22) ||  !CoreExtension::getAttribute($this->env, $this->source, $context["post"], "isTwitter", [], "any", false, false, true, 22))) {
                        // line 23
                        yield "                    <a href=\"https://bsky.app/profile/";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "handle", [], "any", false, false, true, 23), "html", null, true);
                        yield "\" target=\"_blank\" rel=\"noopener\"
                      class=\"profile_name name twitter_handle\">";
                        // line 24
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "name", [], "any", false, false, true, 24), "html", null, true);
                        yield "</a>
                    <div class=\"twitter_handle\">@";
                        // line 25
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "handle", [], "any", false, false, true, 25), "html", null, true);
                        yield "</div>
                  ";
                    }
                    // line 27
                    yield "                </div>
              </div>
              <div class=\"tweet_meta\">
                ";
                    // line 30
                    if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, $context["post"], "isTwitter", [], "any", false, false, true, 30)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
                        // line 31
                        yield "                  <a href=\"https://twitter.com/";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "handle", [], "any", false, false, true, 31), "html", null, true);
                        yield "/statuses/";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "tweet_id", [], "any", false, false, true, 31), "html", null, true);
                        yield "\" target=\"_blank\"
                    rel=\"noopener\"
                    class=\"bird\" title=\"";
                        // line 33
                        yield t("Open this tweet", array());
                        yield "\"></a>
                  <div class=\"tweet_timestamp\">";
                        // line 34
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "timestamp", [], "any", false, false, true, 34), "html", null, true);
                        yield "</div>
                ";
                    } elseif (( !CoreExtension::getAttribute($this->env, $this->source,                     // line 35
$context["post"], "isTwitter", [], "any", true, true, true, 35) ||  !CoreExtension::getAttribute($this->env, $this->source, $context["post"], "isTwitter", [], "any", false, false, true, 35))) {
                        // line 36
                        yield "                  <a href=\"https://bsky.app/profile/";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "handle", [], "any", false, false, true, 36), "html", null, true);
                        yield "/post/";
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "tweet_id", [], "any", false, false, true, 36), "html", null, true);
                        yield "\" target=\"_blank\" rel=\"noopener\" class=\"bsky\" title=\"";
                        yield t("Open this tweet", array());
                        yield "\"></a>
                  <div class=\"tweet_timestamp\">";
                        // line 37
                        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "timestamp", [], "any", false, false, true, 37), "html", null, true);
                        yield "</div>
                ";
                    }
                    // line 39
                    yield "              </div>
            </div>
            ";
                    // line 41
                    if ((CoreExtension::getAttribute($this->env, $this->source, $context["post"], "photos", [], "any", true, true, true, 41) &&  !Twig\Extension\CoreExtension::testEmpty(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "photos", [], "any", false, false, true, 41)))) {
                        // line 42
                        yield "              ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "photos", [], "any", false, false, true, 42));
                        foreach ($context['_seq'] as $context["_key"] => $context["photo"]) {
                            // line 43
                            yield "                <div class=\"centerContainer\"><img class=\"tweet_image\" src=\"";
                            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["photo"], "url", [], "any", false, false, true, 43), "html", null, true);
                            yield "\" alt/></div>
              ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['photo'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 45
                        yield "            ";
                    }
                    // line 46
                    yield "            <div class=\"tweet_text\">";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(CoreExtension::getAttribute($this->env, $this->source, $context["post"], "content", [], "any", false, false, true, 46));
                    yield "</div>
          </div>
        ";
                } else {
                    // line 49
                    yield "          <div class=\"socialblock card forum_topic\">
            <div class=\"forum_info\">
              <div class=\"forum_title\"><a href=\"";
                    // line 51
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "url", [], "any", false, false, true, 51), "html", null, true);
                    yield "\" class=\"title\"
                                          title=\"";
                    // line 52
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "title", [], "any", false, false, true, 52), "html", null, true);
                    yield "\">";
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "title", [], "any", false, false, true, 52), "html", null, true);
                    yield "</a></div>
              <div class=\"forum_icon\"><a href=\"";
                    // line 53
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "url", [], "any", false, false, true, 53), "html", null, true);
                    yield "\" class=\"speechbubble\" title=\"";
                    yield t("Open this post", array());
                    yield "\">
                  <svg version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\"
                       xml:space=\"preserve\">
<g>
  <path d=\"M20.363,3.578C18.735,1.985,16.485,1,14,1S9.265,1.985,7.637,3.578C6.008,5.17,5,7.57,5,10c0,0.372,0.031,0.73,0.077,1.082
\t\tc-1.021,0.171-1.938,0.638-2.639,1.324C1.55,13.274,1,14.584,1,15.909c0,1.403,0.55,2.565,1.438,3.485L6,23v-2.4
\t\tc1.356,0,2.492-0.537,3.38-1.406c0.369-0.361,0.662-0.77,0.899-1.208C11.414,18.597,12.671,19,14,19v4l6.363-6.611
\t\tC21.992,14.703,23,12.572,23,10C23,7.57,21.992,5.17,20.363,3.578z M18.922,15.002L16,18.038V17h-2
\t\tc-1.131,0-2.231-0.26-3.218-0.746c0.009-0.116,0.036-0.224,0.036-0.345c0-1.325-0.55-2.635-1.438-3.503
\t\tc-0.618-0.605-1.407-1.034-2.284-1.249C7.036,10.769,7,10.381,7,10c0-1.852,0.78-3.765,2.035-4.992C10.359,3.713,12.122,3,14,3
\t\ts3.641,0.713,4.965,2.008C20.22,6.235,21,8.148,21,10C21,11.892,20.302,13.574,18.922,15.002z\"/>
</g>
</svg>
                </a>
                <div class=\"timestamp\">";
                    // line 67
                    yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["post"], "timestamp", [], "any", false, false, true, 67), "html", null, true);
                    yield "</div>
              </div>
            </div>
            <div class=\"info\">
              <div class=\"op\">";
                    // line 71
                    yield t("Posted in <span class=\"forum_name\"><a href=\"@post.forum_url\"
                                                                               title=\"@post.forum\">@post.forum</a></span>
                  by <span class=\"op_name\">@post.handle</span>", array("@post.forum_url" => CoreExtension::getAttribute($this->env, $this->source, $context["post"], "forum_url", [], "any", false, false, true, 71), "@post.forum" => CoreExtension::getAttribute($this->env, $this->source,                     // line 72
$context["post"], "forum", [], "any", false, false, true, 72), "@post.forum" => CoreExtension::getAttribute($this->env, $this->source, $context["post"], "forum", [], "any", false, false, true, 72), "@post.handle" => CoreExtension::getAttribute($this->env, $this->source,                     // line 73
$context["post"], "handle", [], "any", false, false, true, 73), ));
                    // line 74
                    yield "              </div>
            </div>
          </div>
        ";
                }
                // line 78
                yield "      ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['post'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 79
            yield "    </div>
  ";
        }
        // line 81
        yield "</div>";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["posts"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/socialblock/templates/socialblock-block.html.twig";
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
        return array (  226 => 81,  222 => 79,  216 => 78,  210 => 74,  208 => 73,  207 => 72,  204 => 71,  197 => 67,  178 => 53,  172 => 52,  168 => 51,  164 => 49,  157 => 46,  154 => 45,  145 => 43,  140 => 42,  138 => 41,  134 => 39,  129 => 37,  120 => 36,  118 => 35,  114 => 34,  110 => 33,  102 => 31,  100 => 30,  95 => 27,  90 => 25,  86 => 24,  81 => 23,  79 => 22,  72 => 21,  70 => 20,  65 => 18,  60 => 15,  57 => 14,  53 => 13,  50 => 12,  48 => 11,  44 => 9,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{#
/**
 * @file
 * Default theme implementation for the socialblock
 *
 * @ingroup themeable
 */
#}

<div class=\"socialblockWrapper\">
  {% if posts is defined and posts is not empty %}
    <div class=\"socialblock container\">
      {% for post in posts %}
        {% if post.type == 'tweet' %}
          <div class=\"socialblock card tweet\">
            <div class=\"tweet_info\">
              <div class=\"tweet_profile\">
                <img class=\"profile_image\" src=\"{{ post.profile_img }}\" alt>
                <div class=\"profile_name\">
                  {% if post.isTwitter %}
                    <a href=\"https://twitter.com/{{ post.handle }}\" target=\"_blank\" rel=\"noopener\" class=\"profile_name name twitter_handle\">@{{ post.handle }}</a>
                  {% elseif post.isTwitter is not defined or not post.isTwitter %}
                    <a href=\"https://bsky.app/profile/{{ post.handle }}\" target=\"_blank\" rel=\"noopener\"
                      class=\"profile_name name twitter_handle\">{{ post.name }}</a>
                    <div class=\"twitter_handle\">@{{ post.handle }}</div>
                  {% endif %}
                </div>
              </div>
              <div class=\"tweet_meta\">
                {% if post.isTwitter %}
                  <a href=\"https://twitter.com/{{ post.handle }}/statuses/{{ post.tweet_id }}\" target=\"_blank\"
                    rel=\"noopener\"
                    class=\"bird\" title=\"{% trans %}Open this tweet{% endtrans %}\"></a>
                  <div class=\"tweet_timestamp\">{{ post.timestamp }}</div>
                {% elseif post.isTwitter is not defined or not post.isTwitter %}
                  <a href=\"https://bsky.app/profile/{{ post.handle }}/post/{{ post.tweet_id }}\" target=\"_blank\" rel=\"noopener\" class=\"bsky\" title=\"{% trans %}Open this tweet{% endtrans %}\"></a>
                  <div class=\"tweet_timestamp\">{{ post.timestamp }}</div>
                {% endif %}
              </div>
            </div>
            {% if post.photos is defined and post.photos is not empty %}
              {% for photo in post.photos %}
                <div class=\"centerContainer\"><img class=\"tweet_image\" src=\"{{ photo.url }}\" alt/></div>
              {% endfor %}
            {% endif %}
            <div class=\"tweet_text\">{{ post.content|raw }}</div>
          </div>
        {% else %}
          <div class=\"socialblock card forum_topic\">
            <div class=\"forum_info\">
              <div class=\"forum_title\"><a href=\"{{ post.url }}\" class=\"title\"
                                          title=\"{{ post.title }}\">{{ post.title }}</a></div>
              <div class=\"forum_icon\"><a href=\"{{ post.url }}\" class=\"speechbubble\" title=\"{% trans %}Open this post{% endtrans %}\">
                  <svg version=\"1.1\" xmlns=\"http://www.w3.org/2000/svg\" xmlns:xlink=\"http://www.w3.org/1999/xlink\"
                       xml:space=\"preserve\">
<g>
  <path d=\"M20.363,3.578C18.735,1.985,16.485,1,14,1S9.265,1.985,7.637,3.578C6.008,5.17,5,7.57,5,10c0,0.372,0.031,0.73,0.077,1.082
\t\tc-1.021,0.171-1.938,0.638-2.639,1.324C1.55,13.274,1,14.584,1,15.909c0,1.403,0.55,2.565,1.438,3.485L6,23v-2.4
\t\tc1.356,0,2.492-0.537,3.38-1.406c0.369-0.361,0.662-0.77,0.899-1.208C11.414,18.597,12.671,19,14,19v4l6.363-6.611
\t\tC21.992,14.703,23,12.572,23,10C23,7.57,21.992,5.17,20.363,3.578z M18.922,15.002L16,18.038V17h-2
\t\tc-1.131,0-2.231-0.26-3.218-0.746c0.009-0.116,0.036-0.224,0.036-0.345c0-1.325-0.55-2.635-1.438-3.503
\t\tc-0.618-0.605-1.407-1.034-2.284-1.249C7.036,10.769,7,10.381,7,10c0-1.852,0.78-3.765,2.035-4.992C10.359,3.713,12.122,3,14,3
\t\ts3.641,0.713,4.965,2.008C20.22,6.235,21,8.148,21,10C21,11.892,20.302,13.574,18.922,15.002z\"/>
</g>
</svg>
                </a>
                <div class=\"timestamp\">{{ post.timestamp }}</div>
              </div>
            </div>
            <div class=\"info\">
              <div class=\"op\">{% trans %}Posted in <span class=\"forum_name\"><a href=\"{{ post.forum_url }}\"
                                                                               title=\"{{ post.forum }}\">{{ post.forum }}</a></span>
                  by <span class=\"op_name\">{{ post.handle }}</span>{% endtrans %}
              </div>
            </div>
          </div>
        {% endif %}
      {% endfor %}
    </div>
  {% endif %}
</div>", "modules/socialblock/templates/socialblock-block.html.twig", "D:\\xampp11\\htdocs\\devportal-11.x-10.0.8.6-20260106-1039\\modules\\socialblock\\templates\\socialblock-block.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 11, "for" => 13, "trans" => 33];
        static $filters = ["escape" => 18, "raw" => 46];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                ['if', 'for', 'trans'],
                ['escape', 'raw'],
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
