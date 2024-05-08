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

/* add_category.twig */
class __TwigTemplate_34b078bea98dc5003489151d5968735676e004bc89037d649b508edd357ea848 extends Template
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
    <title>Add Category</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/category_action.php\" method=\"post\">
    <div class=\"container mt-5\">
        <h2>Add Category</h2>
        <a href=\"index.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
        <label for=\"name\">Category Name:</label>
        <input type=\"text\" id=\"name\" name=\"name\" class=\"form-control\" required>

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
        return "add_category.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo()
    {
        return array (  37 => 2,);
    }

    public function getSourceContext()
    {
        return new Source("{# add_category.twig #}
<!DOCTYPE html>
<html lang=\"en\">
<head>
    <meta charset=\"UTF-8\">
    <title>Add Category</title>
    <link rel=\"stylesheet\" href=\"../style.css\" />
    <link href=\"https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css\" rel=\"stylesheet\" integrity=\"sha384-0evHe/X+R7YkIZDRvuzKMRqM+OrBnVFBL6DOitfPri4tjfHxaWutUpFmBp4vmVor\" crossorigin=\"anonymous\" />
</head>
<body>
<form action=\"/admin/category_action.php\" method=\"post\">
    <div class=\"container mt-5\">
        <h2>Add Category</h2>
        <a href=\"index.php\" class=\"btn btn-secondary d-flex justify-content-end\">Cancel</a>
        <label for=\"name\">Category Name:</label>
        <input type=\"text\" id=\"name\" name=\"name\" class=\"form-control\" required>

        <button type=\"submit\" class=\"btn btn-primary\">Submit</button>
    </div>
</form>
</body>
</html>
", "add_category.twig", "/var/www/html/admin/templates/add_category.twig");
    }
}
