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

/* edit_category.twig */
class __TwigTemplate_67e4b852c3827b283d4af9083818ee632ba41218e39697962f6ee9e9f4229cac extends Template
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
    <title>Edit Category</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/category_edit_action.php\" method=\"post\" enctype=\"multipart/form-data\">
    <div class=\"container mt-5\">
        <h2>Edit Category</h2>
        <a href=\"list_categories.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
        <form action=\"category_action.php\" method=\"post\">
            <input type=\"hidden\" name=\"catid\" value=\"";
        // line 16
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["category"] ?? null), "catid", [], "any", false, false, false, 16), "html", null, true);
        echo "\">
            <div class=\"form-group\">
                <label for=\"categoryName\">Category Name</label>
                <input type=\"text\" class=\"form-control\" id=\"categoryName\" name=\"name\" value=\"";
        // line 19
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["category"] ?? null), "name", [], "any", false, false, false, 19), "html", null, true);
        echo "\" required>
            </div>
            <button type=\"submit\" class=\"btn btn-primary\">Update Category</button>
        </form>

        <h3 class=\"mt-4\">Products in this Category</h3>
        <table class=\"table\">
            <thead>
            <tr>
                <th>Product Name</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            ";
        // line 33
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable(($context["products"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["product"]) {
            // line 34
            echo "                <tr>
                    <td>";
            // line 35
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "name", [], "any", false, false, false, 35), "html", null, true);
            echo "</td>
                    <td>
                        <a href=\"edit_product.php?pid=";
            // line 37
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "pid", [], "any", false, false, false, 37), "html", null, true);
            echo "\" class=\"btn btn-info btn-sm\">Edit</a>
                        <form action=\"product_delete_action.php\" method=\"post\" class=\"d-inline\">
                            <input type=\"hidden\" name=\"pid\" value=\"";
            // line 39
            echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, $context["product"], "pid", [], "any", false, false, false, 39), "html", null, true);
            echo "\">
                            <button type=\"submit\" class=\"btn btn-danger btn-sm\">Delete</button>
                        </form>
                    </td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['product'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 45
        echo "            </tbody>
        </table>

        <h3 class=\"mt-4\">Add Product to Category</h3>
        <form action=\"product_action.php\" method=\"post\">
            <input type=\"hidden\" name=\"catid\" value=\"";
        // line 50
        echo twig_escape_filter($this->env, twig_get_attribute($this->env, $this->source, ($context["category"] ?? null), "catid", [], "any", false, false, false, 50), "html", null, true);
        echo "\">
            <div class=\"form-group\">
                <label for=\"productName\">Name</label>
                <input type=\"text\" class=\"form-control\" id=\"productName\" name=\"name\" required>
                <label for=\"price\">Price:</label>
                <input type=\"number\" id=\"price\" name=\"price\" class=\"form-control\" step=\"0.01\" required>
                <label for=\"short_description\">Short Description:</label>
                <textarea id=\"short_description\" name=\"short_description\" class=\"form-control\" required></textarea>
                <label for=\"long_description\">Long Description:</label>
                <textarea id=\"long_description\" name=\"long_description\" class=\"form-control\" required></textarea>
                <label for=\"image\">Product Image:</label>
                <input type=\"file\" id=\"image\" name=\"image\" class=\"form-control\" accept=\".jpg, .jpeg, .gif, .png\" required>
            </div>
            <button type=\"submit\" class=\"btn btn-success\">Add Product</button>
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
        return "edit_category.twig";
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
        return array (  112 => 50,  105 => 45,  93 => 39,  88 => 37,  83 => 35,  80 => 34,  76 => 33,  59 => 19,  53 => 16,  37 => 2,);
    }

    public function getSourceContext()
    {
        return new Source("{# edit_category.twig #}
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>Edit Category</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/category_edit_action.php\" method=\"post\" enctype=\"multipart/form-data\">
    <div class=\"container mt-5\">
        <h2>Edit Category</h2>
        <a href=\"list_categories.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
        <form action=\"category_action.php\" method=\"post\">
            <input type=\"hidden\" name=\"catid\" value=\"{{ category.catid }}\">
            <div class=\"form-group\">
                <label for=\"categoryName\">Category Name</label>
                <input type=\"text\" class=\"form-control\" id=\"categoryName\" name=\"name\" value=\"{{ category.name }}\" required>
            </div>
            <button type=\"submit\" class=\"btn btn-primary\">Update Category</button>
        </form>

        <h3 class=\"mt-4\">Products in this Category</h3>
        <table class=\"table\">
            <thead>
            <tr>
                <th>Product Name</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            {% for product in products %}
                <tr>
                    <td>{{ product.name }}</td>
                    <td>
                        <a href=\"edit_product.php?pid={{ product.pid }}\" class=\"btn btn-info btn-sm\">Edit</a>
                        <form action=\"product_delete_action.php\" method=\"post\" class=\"d-inline\">
                            <input type=\"hidden\" name=\"pid\" value=\"{{ product.pid }}\">
                            <button type=\"submit\" class=\"btn btn-danger btn-sm\">Delete</button>
                        </form>
                    </td>
                </tr>
            {% endfor %}
            </tbody>
        </table>

        <h3 class=\"mt-4\">Add Product to Category</h3>
        <form action=\"product_action.php\" method=\"post\">
            <input type=\"hidden\" name=\"catid\" value=\"{{ category.catid }}\">
            <div class=\"form-group\">
                <label for=\"productName\">Name</label>
                <input type=\"text\" class=\"form-control\" id=\"productName\" name=\"name\" required>
                <label for=\"price\">Price:</label>
                <input type=\"number\" id=\"price\" name=\"price\" class=\"form-control\" step=\"0.01\" required>
                <label for=\"short_description\">Short Description:</label>
                <textarea id=\"short_description\" name=\"short_description\" class=\"form-control\" required></textarea>
                <label for=\"long_description\">Long Description:</label>
                <textarea id=\"long_description\" name=\"long_description\" class=\"form-control\" required></textarea>
                <label for=\"image\">Product Image:</label>
                <input type=\"file\" id=\"image\" name=\"image\" class=\"form-control\" accept=\".jpg, .jpeg, .gif, .png\" required>
            </div>
            <button type=\"submit\" class=\"btn btn-success\">Add Product</button>
        </form>
    </div>
</form>
</body>
</html>
", "edit_category.twig", "/var/www/html/admin/templates/edit_category.twig");
    }
}
