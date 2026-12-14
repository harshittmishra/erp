<pre>
<?php

use Arbor\database\DB;
use Arbor\database\schema\Table;
use Arbor\database\schema\Column;

$cases = [];

// Drop tables
$cases[] = fn() => DB::schema()
    ->drop('posts')
    ->dropIfExists('users');

// Truncate tables
$cases[] = fn() => DB::schema()
    ->truncate('posts')
    ->truncate('users');

// Rename tables
$cases[] = fn() => DB::schema()
    ->rename('users', 'customers')
    ->rename('posts', 'articles');

// Rename column
$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->renameColumn('name', 'full_name');
        $table->string('description')->first();
        $table->string('description')->after('name');
    });

// Modify column
$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->modifyColumn('email', function (Column $column) {
            $column->setType('string', ['length' => 150]);
            $column->nullable();
        });
    });

// Multiple column operations
$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->dropColumn('old_name');
        $table->renameColumn('name', 'full_name');

        $table->modifyColumn('email', function (Column $column) {
            $column->setType('string', ['length' => 150]);
            $column->nullable();
        });
    });

// Index operations
$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->dropIndex('users_name_index');
        $table->dropIndex('users_email_unique');
        $table->dropIndex('users_bio_fulltext');
        $table->dropPrimary();

        $table->renameIndex(
            'users_old_index',
            'users_new_index'
        );
    });

// Foreign key operations
$cases[] = fn() => DB::schema()
    ->alter('orders', function (Table $table) {
        $table->dropForeign('orders_user_id_foreign');
    });

// Create table with options
$cases[] = fn() => DB::schema()
    ->create('users', function (Table $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();

        $table->engine('InnoDB');
        $table->charset('utf8mb4');
        $table->collation('utf8mb4_unicode_ci');
        $table->comment('Application users');
    });

// Alter table with multiple operations
$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->string('username', 100);
        $table->dropColumn('old_name');

        $table->engine('InnoDB');
        $table->charset('utf8mb4');
        $table->comment('Updated users table');
    });

// Table comment
$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->comment("User's information");
    });

$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->comment('User accounts');
    });

// Table options
$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->engine('InnoDB');
        $table->charset('utf8mb4');
        $table->collation('utf8mb4_unicode_ci');
        $table->comment('Updated user information');
    });

// Create table
$cases[] = fn() => DB::schema()
    ->create('users', function (Table $table) {
        $table->id();
        $table->string('name');
    });

// Create if not exists
$cases[] = fn() => DB::schema()
    ->createIfNotExists('users', function (Table $table) {
        $table->id();
        $table->string('name');
    });

// Create temporary table
$cases[] = fn() => DB::schema()
    ->createTemporary('temp_users', function (Table $table) {
        $table->id();
    });

// Tiny integers
$cases[] = fn() => DB::schema()
    ->create('users', function (Table $table) {
        $table->id();
        $table->tinyInteger('age');
        $table->tinyInteger('status')->unsigned()->default(1);
    });

// Small integers
$cases[] = fn() => DB::schema()
    ->create('products', function (Table $table) {
        $table->id();
        $table->smallInteger('quantity')->unsigned()->default(0);
        $table->smallInteger('priority')->default(1);
    });

$cases[] = fn() => DB::schema()
    ->create('products', function (Table $table) {
        $table->id();

        $table->mediumInteger('stock_quantity')->unsigned()->default(0);
    });

$cases[] = fn() => DB::schema()
    ->create('products', function (Table $table) {
        $table->id();

        $table->float('weight');

        $table->float('rating', 2)->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('products', function (Table $table) {
        $table->id();

        $table->double('latitude');

        $table->double('longitude', 2)->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('invoices', function (Table $table) {
        $table->id();

        $table->date('invoice_date');

        $table->date('due_date')->nullable();

        $table->date('delivery_date')->default('2026-12-04');
    });

$cases[] = fn() => DB::schema()
    ->create('work_shifts', function (Table $table) {
        $table->id();

        $table->time('start_time');

        $table->time('end_time');

        $table->time('break_duration')->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('transactions', function (Table $table) {
        $table->id();

        $table->dateTime('transaction_at');

        $table->dateTime('processed_at')->nullable();
    });


$cases[] = fn() => DB::schema()
    ->create('products', function (Table $table) {
        $table->id();

        $table->string('name');

        $table->json('attributes')->nullable();

        $table->json('metadata')->default('{}');
    });

$cases[] = fn() => DB::schema()
    ->create('users', function (Table $table) {
        $table->id();

        $table->uuid('public_id')->unique();

        $table->string('name');
    });

$cases[] = fn() => DB::schema()
    ->create('documents', function (Table $table) {
        $table->id();

        $table->string('filename');

        $table->binary('content')->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('documents', function (Table $table) {
        $table->id();

        $table->mediumText('content');

        $table->mediumText('description')->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('documents', function (Table $table) {
        $table->id();

        $table->longText('content');

        $table->longText('raw_data')->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('attachments', function (Table $table) {
        $table->id();

        $table->binary('signature', 16);
        $table->varbinary('token', 64);
        $table->blob('content')->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('attachments', function (Table $table) {
        $table->id();

        $table->string('filename');

        $table->mediumBlob('content')->nullable();
        $table->longBlob('content')->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('settings', function (Table $table) {
        $table->id();

        $table->tinyText('description')->nullable();
    });


$cases[] = fn() => DB::schema()
    ->create('orders', function (Table $table) {
        $table->id();

        $table->enum('status', [
            'pending',
            'processing',
            'completed',
            'cancelled',
        ])->default('pending');
    });

$cases[] = fn() => DB::schema()
    ->create('users', function (Table $table) {
        $table->id();

        $table->set('permissions', [
            'read',
            'write',
            'delete',
        ])->default('read');
    });

$cases[] = fn() => DB::schema()
    ->create('financial_years', function (Table $table) {
        $table->id();

        $table->year('year');

        $table->year('previous_year')->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('transactions', function (Table $table) {
        $table->id();

        $table->dateTime('created_at', 3);

        $table->dateTime('processed_at', 6)->nullable();

        $table->timestamp('updated_at', false, 3);

        $table->timestamp('deleted_at', true, 6);
    });


$cases[] = fn() => DB::schema()
    ->create('warehouses', function (Table $table) {
        $table->id();

        $table->string('name');

        $table->point('location');

        $table->polygon('service_area')->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('warehouses', function (Table $table) {
        $table->id();

        $table->point('location')->spatial();
    });

$cases[] = fn() => DB::schema()
    ->create('warehouses', function (Table $table) {
        $table->id();
        $table->string('name')
            ->nullable()
            ->comment('Customer full name');
        $table->dateTime('updated_at')
            ->useCurrentOnUpdate();
        $table->point('location')
            ->nullable()
            ->srid(4326);
        $table->index('email', algorithm: 'BTREE');
        $table->index(
            'name',
            prefixLengths: ['name' => 20]
        );

        $table->index(
            ['first_name', 'last_name'],
            prefixLengths: [
                'first_name' => 10,
                'last_name' => 15,
            ]
        );

        $table->index(
            'name',
            name: 'idx_name',
            algorithm: 'BTREE',
            prefixLengths: ['name' => 20]
        );

        $table->index(
            'name',
            orders: ['name' => 'DESC']
        );

        $table->index(
            ['first_name', 'last_name'],
            orders: [
                'first_name' => 'ASC',
                'last_name' => 'DESC',
            ]
        );

        $table->index(
            ['first_name', 'last_name'],
            name: 'idx_names',
            algorithm: 'BTREE',
            prefixLengths: [
                'first_name' => 10,
                'last_name' => 15,
            ],
            orders: [
                'first_name' => 'ASC',
                'last_name' => 'DESC',
            ]
        );

        $table->decimal('total')
            ->generatedAs('price * quantity')
            ->stored();

        $table->decimal('total')
            ->generatedAs('price * quantity')
            ->stored()
            ->virtual();
    });

$cases[] = fn() => DB::schema()
    ->create('string_types', function (Table $table) {
        $table->id();

        $table->char('code', 10);
        $table->string('name');
        $table->string('username', 100);
        $table->tinyText('short_description');
        $table->text('description');
        $table->mediumText('content');
        $table->longText('article');
    });

$cases[] = fn() => DB::schema()
    ->create('integer_types', function (Table $table) {
        $table->id();

        $table->tinyInteger('tiny');
        $table->smallInteger('small');
        $table->mediumInteger('medium');
        $table->integer('normal');
        $table->bigInteger('big');

        $table->tinyInteger('unsigned_tiny')->unsigned();
        $table->smallInteger('unsigned_small')->unsigned();
        $table->mediumInteger('unsigned_medium')->unsigned();
        $table->integer('unsigned_normal')->unsigned();
        $table->bigInteger('unsigned_big')->unsigned();
    });

$cases[] = fn() => DB::schema()
    ->create('numeric_types', function (Table $table) {
        $table->id();

        $table->decimal('price', 10, 2);
        $table->decimal('tax', 8, 3);
        $table->float('temperature');
        $table->double('distance');

        $table->decimal('balance', 12, 2)->unsigned();
        $table->decimal('discount', 5, 2)->default(0);
    });

$cases[] = fn() => DB::schema()
    ->create('column_defaults', function (Table $table) {
        $table->id();

        $table->string('name')->default('Guest');
        $table->integer('age')->default(18);
        $table->boolean('active')->default(true);
        $table->decimal('balance', 10, 2)->default(0);
        $table->json('settings')->default('{}');
        $table->date('registered_on')->default('2026-12-04');
    });

$cases[] = fn() => DB::schema()
    ->create('nullable_columns', function (Table $table) {
        $table->id();

        $table->string('required_name')->nullable(false);
        $table->string('optional_name')->nullable();

        $table->integer('required_age');
        $table->integer('optional_age')->nullable();

        $table->text('required_content');
        $table->text('optional_content')->nullable();
    });

$cases[] = fn() => DB::schema()
    ->create('column_comments', function (Table $table) {
        $table->id();

        $table->string('name')
            ->comment('Customer full name');

        $table->string('email')
            ->comment('Primary email address');

        $table->text('notes')
            ->nullable()
            ->comment('Internal notes');
    });

$cases[] = fn() => DB::schema()
    ->create('column_positions', function (Table $table) {
        $table->id();

        $table->string('first_name');
        $table->string('middle_name')->after('first_name');
        $table->string('last_name')->after('middle_name');

        $table->string('reference')->first();
    });


$cases[] = fn() => DB::schema()
    ->create('auto_increment_test', function (Table $table) {
        $table->id();

        $table->integer('sequence')
            ->unsigned()
            ->autoIncrement();
    });



$cases[] = fn() => DB::schema()
    ->create('primary_key_test', function (Table $table) {
        $table->integer('id')->primary();
        $table->string('code')->unique();
        $table->string('reference')->unique();
    });


$cases[] = fn() => DB::schema()
    ->create('unique_constraints', function (Table $table) {
        $table->id();

        $table->string('email')->unique();
        $table->string('username')->unique('custom_username_unique');

        $table->string('phone');
        $table->unique(['phone', 'email'], 'phone_email_unique');
    });

$cases[] = fn() => DB::schema()
    ->create('index_types', function (Table $table) {
        $table->id();

        $table->string('name');
        $table->text('description');

        $table->index('name');
        $table->unique('description', 'description_unique');
        $table->fullText('description');
    });

$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->dropColumn('middle_name');
        $table->dropColumn('temporary_code');
        $table->dropColumn(['old_email', 'old_phone']);
    });

$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->renameColumn('first_name', 'given_name');
        $table->renameColumn('last_name', 'family_name');
        $table->renameColumn('phone', 'mobile_number');
    });

$cases[] = fn() => DB::schema()
    ->alter('users', function (Table $table) {
        $table->modifyColumn('name', function (Column $column) {
            $column->setType('string', ['length' => 150]);
            $column->nullable();
            $column->default('Unknown');
        });

        $table->modifyColumn('age', function (Column $column) {
            $column->setType('integer');
            $column->unsigned();
        });
    });

$cases[] = fn() => DB::schema()
    ->create('order_items', function (Table $table) {
        $table->integer('order_id');
        $table->integer('product_id');

        $table->integer('quantity')->default(1);

        $table->primary(['order_id', 'product_id']);
    });

$cases[] = fn() => DB::schema()
    ->create('posts', function (Table $table) {
        $table->id();

        $table->integer('user_id');

        $table->foreign('user_id', 'users', 'id');
    });

$cases[] = fn() => DB::schema()
    ->create('comments', function (Table $table) {
        $table->id();

        $table->integer('post_id');

        $table->foreign('post_id', 'posts', 'id')
            ->onDelete('CASCADE')
            ->onUpdate('CASCADE');
    });

$cases[] = fn() => DB::schema()
    ->create('tasks', function (Table $table) {
        $table->id();

        $table->integer('assigned_to')->nullable();

        $table->foreign('assigned_to', 'users', 'id')
            ->onDelete('SET NULL')
            ->onUpdate('CASCADE');
    });

$cases[] = fn() => DB::schema()
    ->create('tasks', function (Table $table) {
        $table->id();

        $table->integer('assigned_to')->nullable();

        $table->foreign('assigned_to', 'users', 'id')
            ->onDelete('SET NULL')
            ->onUpdate('CASCADE');
    });

$cases[] = fn() => DB::schema()
    ->create('payments', function (Table $table) {
        $table->id();

        $table->integer('user_id');
        $table->integer('order_id');

        $table->decimal('amount', 10, 2);

        $table->foreign('assigned_to', 'users', 'id')
            ->onDelete('CASCADE');

        $table->foreign('assigned_to', 'users', 'id')
            ->onDelete('RESTRICT');
    });

$cases[] = fn() => DB::schema()
    ->create('index_combinations', function (Table $table) {
        $table->id();

        $table->string('first_name');
        $table->string('last_name');
        $table->string('email');
        $table->integer('age');

        $table->index(
            ['first_name', 'last_name'],
            name: 'idx_full_name'
        );

        $table->unique(
            ['email', 'age'],
            'unique_email_age'
        );
    });

$cases[] = fn() => DB::schema()
    ->create('index_algorithms', function (Table $table) {
        $table->id();

        $table->string('name');
        $table->string('email');
        $table->text('content');

        $table->index('name', algorithm: 'BTREE');
        $table->index('email', algorithm: 'HASH');
        $table->fullText('content');
        $table->spatial('location');
    });

// Execute all test cases
foreach ($cases as $index => $case) {
    echo "\n\n========== TEST CASE " . ($index + 1) . " ==========\n\n";

    $schema = $case();

    print_r($schema->toSql());
    print_r($schema->inspect());
}

exit;
