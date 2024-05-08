<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;

/* list_categories.twig */
class __TwigTemplate_e7cfc6b50f547b4731edd5590b27db2a3a59be52d2cbd2e893716c7426e4c1f3 extends Template
{
    private $source;
    private $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = [])
    {
        $macros = $this->macros;
        // line 2
        echo "<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>List of Categories</title>
    <link href=\"https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css\" rel=\"stylesheet\">
</head>
<body>
<div class=\"container py-2\">
    <h1 class=\"mt-4 mb-3\">Categories Modification</h1>
    <table class=\"table\">
        <thead>
        <tr>
            <th>Name</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        ";
        // line 20
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["categories"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 21
            echo "            <tr>
                <td>";
            // line 22
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 22), "html", null, true);
            echo "</td>
                <td>
                    <form action=\"/admin/delete_category.php\" method=\"get\">
                        <input type=\"hidden\" name=\"catid\" value=\"";
            // line 25
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category"], "catid", [], "any", false, false, false, 25), "html", null, true);
            echo "\">
                        <a href=\"edit_category.php?catid=";
            // line 26
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category"], "catid", [], "any", false, false, false, 26), "html", null, true);
            echo "\" class=\"btn btn-primary btn-sm\">Edit</a>
                        <button type=\"submit\" class=\"btn btn-danger btn-sm\">Delete</button>
                    </form>
                </td>
            </tr>
        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 32
        echo "        <a href=\"index.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
        </tbody>
    </table>
</div>
</body>
</html>
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "list_categories.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable()
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  86 => 32,  74 => 26,  70 => 25,  64 => 22,  61 => 21,  57 => 20,  37 => 2,);
    }

    public function getSourceContext()
    {
        return new Source("{# list_categories.twig #}
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>List of Categories</title>
    <link href=\"https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css\" rel=\"stylesheet\">
</head>
<body>
<div class=\"container py-2\">
    <h1 class=\"mt-4 mb-3\">Categories Modification</h1>
    <table class=\"table\">
        <thead>
        <tr>
            <th>Name</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        {% for category in categories %}
            <tr>
                <td>{{ category.name }}</td>
                <td>
                    <form action=\"/admin/delete_category.php\" method=\"get\">
                        <input type=\"hidden\" name=\"catid\" value=\"{{ category.catid }}\">
                        <a href=\"edit_category.php?catid={{ category.catid }}\" class=\"btn btn-primary btn-sm\">Edit</a>
                        <button type=\"submit\" class=\"btn btn-danger btn-sm\">Delete</button>
                    </form>
                </td>
            </tr>
        {% endfor %}
        <a href=\"index.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
        </tbody>
    </table>
</div>
</body>
</html>
", "list_categories.twig", "/var/www/html/admin/templates/list_categories.twig");
    }
}
