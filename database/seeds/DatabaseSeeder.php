<?php

use App\City;
use App\Country;
use App\State;
use App\Organization;
use App\Permission;
use App\Role;
use App\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Ask for db migration refresh, default is no
        if ($this->command->confirm('Do you wish to refresh migration before seeding, it will clear all old data ?')) {
            // Call the php artisan migrate:refresh
            $this->command->call('migrate:refresh');
            $this->command->warn("Data cleared, starting from blank database.");
        }

        // Seed the default permissions
        $permissions = Permission::defaultPermissions();

        foreach ($permissions as $perms) {
            Permission::firstOrCreate(['name' => $perms]);
        }

        $this->command->info('Default Permissions added.');


        // Seed the Country Data
        $this->command->info('inserting country data....');

        $countries = Country::countryData();
        // dd($countries);
        foreach ($countries as $key=> $perms) {
        //    dump($perms['name']);
            Country::firstOrCreate([
                'id'=>$perms['id'],
                'short_name' => $perms['short_name'],
                'name'=>$perms['name']
                ]);
        }
        $this->command->info('Countries added.');

        //seed State data
        $this->command->info('inserting States.....');

        $states = State::stateData();
        // dd($states);
        foreach ($states as $key=> $perms) {
        //    dump($perms['name']);
        State::firstOrCreate([
                    'name'=>$perms['name'],
                    'fk_country_id' => $perms['fk_country_id'],
                ]);
        }
        $this->command->info('States added.');

         //seed City data
        $this->command->info('Inserting cities..........');
        $cities = City::cityData()->chunk(100);
        // dd($cities);
        foreach ($cities as $perms) {
        foreach ($perms as $key => $value) {
            City::firstOrCreate([
                'name'=>$value['name'],
                'fk_state_code' => $value['fk_state_code'],
            ]);
        }

        }
        $this->command->info('cities added.');




        // Confirm roles needed
        if ($this->command->confirm('Create Roles for user, default is admin and user? [y|N]', true)) {

            // Ask for roles from input
            $input_roles = $this->command->ask('Enter roles in comma separate format.', 'Admin,User');

            // Explode roles
            $roles_array = explode(',', $input_roles);

            // add roles
            foreach($roles_array as $role) {
                $role = Role::firstOrCreate(['name' => trim($role)]);

                if( $role->name == 'Admin' ) {
                    // assign all permissions
                    $role->syncPermissions(Permission::all());
                    $this->command->info('Admin granted all the permissions');
                } else {
                    // for others by default only read access
                    $role->syncPermissions(Permission::where('name', 'LIKE', 'view_%')->get());
                }

                // create one user for each role
                $this->createUser($role);

                //create orgamnization data
                // $this->createOrganization();
            }

            $this->command->info('Roles ' . $input_roles . ' added successfully');

        } else {
            Role::firstOrCreate(['name' => 'User']);
            $this->command->info('Added only default user role.');
        }

        // now lets seed some posts for demo
        // factory(\App\Post::class, 30)->create();
        // $this->command->info('Some Posts data seeded.');
        // $this->command->warn('All done :)');
    }

    /**
     * Create a user with given role
     *
     * @param $role
     */
    private function createUser($role)
    {
        $user = factory(User::class)->create();
        $user->assignRole($role->name);

        if( $role->name == 'Admin' ) {
            $this->command->info('Here is your admin details to login:');
            $this->command->warn($user->email);
            $this->command->warn('Password is "password"');
        }
    }

    private function createOrganization(){
        $this->command->confirm('creating organization details.');
        $org = factory(Organization::class)->create();
        $this->command->info('Here is your organization details.');
    }
}
