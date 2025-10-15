<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SchemaHasTableIntegrationTest extends IntegrationBaseTestCase
{
    public function testHasTableWithExistingTable()
    {
        // Create a test table
        Schema::create('test_has_table', function ($table) {
            $table->increments('id');
            $table->point('location');
        });
        
        // Test hasTable
        $result = Schema::hasTable('test_has_table');
        
        $this->assertTrue($result);
        
        // Clean up
        Schema::dropIfExists('test_has_table');
    }
    
    public function testHasTableWithNonExistentTable()
    {
        // Test hasTable with non-existent table
        $result = Schema::hasTable('nonexistent_table_xyz');
        
        $this->assertFalse($result);
    }
    
    public function testHasTableWithSpatialTable()
    {
        // Create a table with spatial columns
        Schema::create('test_spatial_table', function ($table) {
            $table->increments('id');
            $table->geometry('geo');
            $table->point('point');
            $table->lineString('line');
            $table->polygon('poly');
        });
        
        // Test hasTable
        $result = Schema::hasTable('test_spatial_table');
        
        $this->assertTrue($result);
        
        // Clean up
        Schema::dropIfExists('test_spatial_table');
    }
}