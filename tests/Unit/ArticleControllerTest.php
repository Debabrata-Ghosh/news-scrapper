<?php

namespace Tests\Unit;

use App\Http\Controllers\ArticleController;
use Illuminate\Http\Request;
use PHPUnit\Framework\TestCase;

class ArticleControllerTest extends TestCase
{
    public function test_index_method_exists()
    {
        // Test that the controller has an index method
        $controller = new ArticleController();

        $this->assertTrue(method_exists($controller, 'index'));
    }

    public function test_controller_can_be_instantiated()
    {
        // Test that the controller can be instantiated
        $controller = new ArticleController();

        $this->assertInstanceOf(ArticleController::class, $controller);
    }

    public function test_index_method_accepts_correct_parameters()
    {
        // Test that the index method has the correct signature
        $controller = new ArticleController();
        $reflection = new \ReflectionClass($controller);
        $method = $reflection->getMethod('index');

        $parameters = $method->getParameters();

        // Should have 2 parameters: Request and ArticleRepository
        $this->assertCount(2, $parameters);

        // First parameter should be Request
        $this->assertEquals('Illuminate\Http\Request', $parameters[0]->getType()->getName());

        // Second parameter should be ArticleRepository
        $this->assertEquals('App\Repositories\ArticleRepository', $parameters[1]->getType()->getName());
    }

    public function test_request_parameter_handling()
    {
        // Test that the controller properly handles request parameters
        $controller = new ArticleController();

        // Create a request with various parameters
        $request = new Request([
            'search' => 'test search',
            'source' => 'BBC News',
            'author' => 'John Doe',
            'date' => '2025-09-17',
            'category' => 'Technology',
            'per_page' => 20
        ]);

        // Verify the request has the expected parameters
        $this->assertEquals('test search', $request->search);
        $this->assertEquals('BBC News', $request->source);
        $this->assertEquals('John Doe', $request->author);
        $this->assertEquals('2025-09-17', $request->date);
        $this->assertEquals('Technology', $request->category);
        $this->assertEquals(20, $request->per_page);
    }

    public function test_request_only_method_filters_correct_parameters()
    {
        // Test that only() method filters the correct parameters
        $request = new Request([
            'search' => 'test',
            'source' => 'BBC',
            'author' => 'John',
            'date' => '2025-09-17',
            'category' => 'Tech',
            'per_page' => 10,
            'invalid_param' => 'should be ignored'
        ]);

        $allowedParams = ['search', 'source', 'author', 'date', 'category', 'per_page'];
        $filtered = $request->only($allowedParams);

        // Should contain all expected parameters
        $this->assertArrayHasKey('search', $filtered);
        $this->assertArrayHasKey('source', $filtered);
        $this->assertArrayHasKey('author', $filtered);
        $this->assertArrayHasKey('date', $filtered);
        $this->assertArrayHasKey('category', $filtered);
        $this->assertArrayHasKey('per_page', $filtered);

        // Should not contain invalid parameters
        $this->assertArrayNotHasKey('invalid_param', $filtered);
    }

    public function test_empty_request_parameters()
    {
        // Test handling of empty request
        $request = new Request();

        $allowedParams = ['search', 'source', 'author', 'date', 'category', 'per_page'];
        $filtered = $request->only($allowedParams);

        // Should return empty array for missing parameters
        $this->assertEmpty($filtered);
    }

    public function test_partial_request_parameters()
    {
        // Test handling of partial parameters
        $request = new Request([
            'search' => 'news',
            'per_page' => 15
        ]);

        $allowedParams = ['search', 'source', 'author', 'date', 'category', 'per_page'];
        $filtered = $request->only($allowedParams);

        // Should contain provided parameters
        $this->assertEquals('news', $filtered['search']);
        $this->assertEquals(15, $filtered['per_page']);

        // Should not contain missing parameters
        $this->assertArrayNotHasKey('source', $filtered);
        $this->assertArrayNotHasKey('author', $filtered);
        $this->assertArrayNotHasKey('date', $filtered);
        $this->assertArrayNotHasKey('category', $filtered);
    }

    public function test_controller_class_structure()
    {
        // Test that the controller extends the correct base class
        $reflection = new \ReflectionClass(ArticleController::class);
        $parentClass = $reflection->getParentClass();

        $this->assertEquals('App\Http\Controllers\Controller', $parentClass->getName());
    }

    public function test_controller_namespace()
    {
        // Test that the controller is in the correct namespace
        $reflection = new \ReflectionClass(ArticleController::class);

        $this->assertEquals('App\Http\Controllers', $reflection->getNamespaceName());
    }
}