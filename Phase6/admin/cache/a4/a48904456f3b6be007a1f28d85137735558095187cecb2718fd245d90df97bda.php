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

/* add_product.twig */
class __TwigTemplate_6980923208f13cc483ec1348e988670b9d1f7782de0f3919a683e761803e39c8 extends Template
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
    <title>Add Product</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/product_action.php\" method=\"post\" enctype=\"multipart/form-data\">
    <div class=\"container mt-5\">
        <h2>Add Product</h2>
        <a href=\"index.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
        <label for=\"category\">Category:</label>
        <select name=\"catid\" id=\"category\" class=\"form-select\">
            ";
        // line 17
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["categories"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 18
            echo "                <option value=\"";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category"], "catid", [], "any", false, false, false, 18), "html", null, true);
            echo "\">";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 18), "html", null, true);
            echo "</option>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 20
        echo "        </select>

        <label for=\"name\">Name:</label>
        <input type=\"text\" id=\"name\" name=\"name\" class=\"form-control\" required>

        <label for=\"price\">Price:</label>
        <input type=\"number\" id=\"price\" name=\"price\" class=\"form-control\" step=\"0.01\" required>

        <label for=\"short_description\">Short Description:</label>
        <textarea id=\"short_description\" name=\"short_description\" class=\"form-control\" required></textarea>

        <label for=\"long_description\">Long Description:</label>
        <textarea id=\"long_description\" name=\"long_description\" class=\"form-control\" required></textarea>

        <label for=\"image\">Product Image:</label>
        <img src=\"";
        // line 35
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "image", [], "any", false, false, false, 35), "html", null, true);
        echo "\" class=\"img-fluid\" alt=\"\">
        <input type=\"file\" id=\"image\" name=\"image\" class=\"form-control\" accept=\".jpg, .jpeg, .gif, .png\" required>

        <button type=\"submit\" class=\"btn btn-primary\">Submit</button>
    </div>
</form>
</body>
</html>
";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName()
    {
        return "add_product.twig";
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
        return array (  86 => 35,  69 => 20,  58 => 18,  54 => 17,  37 => 2,);
    }

    public function getSourceContext()
    {
        return new Source("{# add_product.twig #}
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>Add Product</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/product_action.php\" method=\"post\" enctype=\"multipart/form-data\">
    <div class=\"container mt-5\">
        <h2>Add Product</h2>
        <a href=\"index.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
        <label for=\"category\">Category:</label>
        <select name=\"catid\" id=\"category\" class=\"form-select\">
            {% for category in categories %}
                <option value=\"{{ category.catid }}\">{{ category.name }}</option>
            {% endfor %}
        </select>

        <label for=\"name\">Name:</label>
        <input type=\"text\" id=\"name\" name=\"name\" class=\"form-control\" required>

        <label for=\"price\">Price:</label>
        <input type=\"number\" id=\"price\" name=\"price\" class=\"form-control\" step=\"0.01\" required>

        <label for=\"short_description\">Short Description:</label>
        <textarea id=\"short_description\" name=\"short_description\" class=\"form-control\" required></textarea>

        <label for=\"long_description\">Long Description:</label>
        <textarea id=\"long_description\" name=\"long_description\" class=\"form-control\" required></textarea>

        <label for=\"image\">Product Image:</label>
        <img src=\"{{ product.image }}\" class=\"img-fluid\" alt=\"\">
        <input type=\"file\" id=\"image\" name=\"image\" class=\"form-control\" accept=\".jpg, .jpeg, .gif, .png\" required>

        <button type=\"submit\" class=\"btn btn-primary\">Submit</button>
    </div>
</form>
</body>
</html>
", "add_product.twig", "/var/www/html/admin/templates/add_product.twig");
    }
}
