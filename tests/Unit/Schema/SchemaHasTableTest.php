<?php

namespace Schema;

use BaseTestCase;
use Grimzy\LaravelMysqlSpatial\MysqlConnection;
use Grimzy\LaravelMysqlSpatial\Schema\Builder;
use Grimzy\LaravelMysqlSpatial\Schema\Grammars\MySqlGrammar;
use Mockery;

class SchemaHasTableTest extends BaseTestCase
{
    public function testHasTable()
    {
        $connection = $this->getConnection();
        
        // Mock the scalar method that Laravel 12 uses
        $connection->shouldReceive('scalar')
            ->once()
            ->andReturn(1); // Table exists
        
        $builder = new Builder($connection);
        
        // This should not throw an error
        $result = $builder->hasTable('geometry');
        
        $this->assertIsBool($result);
        $this->assertTrue($result);
    }
    
    public function testHasTableReturnsFalse()
    {
        $connection = $this->getConnection();
        
        // Mock the scalar method to return 0 (table doesn't exist)
        $connection->shouldReceive('scalar')
            ->once()
            ->andReturn(0);
        
        $builder = new Builder($connection);
        
        $result = $builder->hasTable('nonexistent_table');
        
        $this->assertIsBool($result);
        $this->assertFalse($result);
    }
    
    protected function getConnection()
    {
        $connection = Mockery::mock(MysqlConnection::class);
        $connection->shouldReceive('getTablePrefix')
            ->andReturn('');
        $connection->shouldReceive('getConfig')
            ->andReturn([]);
        
        $grammar = new MySqlGrammar($connection);
        $connection->shouldReceive('getSchemaGrammar')
            ->andReturn($grammar);
        
        return $connection;
    }
}