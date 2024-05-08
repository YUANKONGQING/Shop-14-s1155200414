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

/* edit_product.twig */
class __TwigTemplate_edb9eb62756a485a63b4a11a2014c61a3bf05bb7c84b31044f1af6fb76c7895c extends Template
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
    <title>Edit Product</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/product_edit_action.php\" method=\"post\" enctype=\"multipart/form-data\">
    <div class=\"container mt-5\">
        <h2>Edit Product</h2>
        <a href=\"list_products.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
        <form action=\"product_action.php\" method=\"post\" enctype=\"multipart/form-data\">
            <input type=\"hidden\" name=\"pid\" value=\"";
        // line 16
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "pid", [], "any", false, false, false, 16), "html", null, true);
        echo "\">
            <div class=\"form-group\">
                <label for=\"productName\">Product Name</label>
                <input type=\"text\" class=\"form-control\" id=\"productName\" name=\"name\" value=\"";
        // line 19
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "name", [], "any", false, false, false, 19), "html", null, true);
        echo "\" required>
            </div>
            <div class=\"form-group\">
                <label for=\"productCategory\">Category</label>
                <select class=\"form-control\" id=\"productCategory\" name=\"catid\">
                    ";
        // line 24
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["categories"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["category"]) {
            // line 25
            echo "                        <option value=\"";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category"], "catid", [], "any", false, false, false, 25), "html", null, true);
            echo "\" ";
            if ((0 === twig_compare(twig_get_attribute($this->env, $this->source, $context["category"], "catid", [], "any", false, false, false, 25), twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "catid", [], "any", false, false, false, 25)))) {
                echo "selected";
            }
            echo ">";
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["category"], "name", [], "any", false, false, false, 25), "html", null, true);
            echo "</option>
                    ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['category'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 27
        echo "                </select>
            </div>

            <label for=\"name\">Name:</label>
            <input type=\"text\" id=\"name\" name=\"name\" class=\"form-control\" value=\"";
        // line 31
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "name", [], "any", false, false, false, 31), "html", null, true);
        echo "\" required>

            <label for=\"price\">Price:</label>
            <input type=\"number\" id=\"price\" name=\"price\" class=\"form-control\" value=\"";
        // line 34
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "price", [], "any", false, false, false, 34), "html", null, true);
        echo "\" step=\"0.01\" required>

            <label for=\"short_description\">Short Description:</label>
            <textarea id=\"short_description\" name=\"short_description\" class=\"form-control\" required>";
        // line 37
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "short_description", [], "any", false, false, false, 37), "html", null, true);
        echo "</textarea>

            <label for=\"long_description\">Long Description:</label>
            <textarea id=\"long_description\" name=\"long_description\" class=\"form-control\" required>";
        // line 40
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "long_description", [], "any", false, false, false, 40), "html", null, true);
        echo "</textarea>

            <label for=\"image\">Product Image:</label>
            ";
        // line 43
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "image", [], "any", false, false, false, 43), "html", null, true);
        echo "
            <img src=\"";
        // line 44
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["product"] ?? null), "image", [], "any", false, false, false, 44), "html", null, true);
        echo "\" class=\"img-fluid\" alt=\"\">
            <input type=\"file\" id=\"image\" name=\"image\" class=\"form-control\" accept=\".jpg, .jpeg, .gif, .png\">

            <button type=\"submit\" class=\"btn btn-primary\">Update</button>
        </form>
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
        return "edit_product.twig";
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
        return array (  120 => 44,  116 => 43,  110 => 40,  104 => 37,  98 => 34,  92 => 31,  86 => 27,  71 => 25,  67 => 24,  59 => 19,  53 => 16,  37 => 2,);
    }

    public function getSourceContext()
    {
        return new Source("{# edit_product.twig #}
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>Edit Product</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/product_edit_action.php\" method=\"post\" enctype=\"multipart/form-data\">
    <div class=\"container mt-5\">
        <h2>Edit Product</h2>
        <a href=\"list_products.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
        <form action=\"product_action.php\" method=\"post\" enctype=\"multipart/form-data\">
            <input type=\"hidden\" name=\"pid\" value=\"{{ product.pid }}\">
            <div class=\"form-group\">
                <label for=\"productName\">Product Name</label>
                <input type=\"text\" class=\"form-control\" id=\"productName\" name=\"name\" value=\"{{ product.name }}\" required>
            </div>
            <div class=\"form-group\">
                <label for=\"productCategory\">Category</label>
                <select class=\"form-control\" id=\"productCategory\" name=\"catid\">
                    {% for category in categories %}
                        <option value=\"{{ category.catid }}\" {% if category.catid == product.catid %}selected{% endif %}>{{ category.name }}</option>
                    {% endfor %}
                </select>
            </div>

            <label for=\"name\">Name:</label>
            <input type=\"text\" id=\"name\" name=\"name\" class=\"form-control\" value=\"{{ product.name }}\" required>

            <label for=\"price\">Price:</label>
            <input type=\"number\" id=\"price\" name=\"price\" class=\"form-control\" value=\"{{ product.price }}\" step=\"0.01\" required>

            <label for=\"short_description\">Short Description:</label>
            <textarea id=\"short_description\" name=\"short_description\" class=\"form-control\" required>{{ product.short_description }}</textarea>

            <label for=\"long_description\">Long Description:</label>
            <textarea id=\"long_description\" name=\"long_description\" class=\"form-control\" required>{{ product.long_description }}</textarea>

            <label for=\"image\">Product Image:</label>
            {{ product.image }}
            <img src=\"{{ product.image }}\" class=\"img-fluid\" alt=\"\">
            <input type=\"file\" id=\"image\" name=\"image\" class=\"form-control\" accept=\".jpg, .jpeg, .gif, .png\">

            <button type=\"submit\" class=\"btn btn-primary\">Update</button>
        </form>
    </div>
</form>
</body>
</html>
", "edit_product.twig", "/var/www/html/admin/templates/edit_product.twig");
    }
}
