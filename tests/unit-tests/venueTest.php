<?php

class venueTest extends EO_UnitTestCase
{

	protected function setUp(): void {
		parent::setUp();

		global $wpdb;

		$wpdb->query( 'DELETE FROM ' . $wpdb->eo_venuemeta );
	}

	/**
	 * When an event is saved, if a new venue fails to create because it already exists
	 * we assign the event the ID of the pre-existing venue. To identify if a duplicate
	 * venue is created we use the returned error code (returned by wp_insert_term()).
	 * This unit test is to check if that error code ever changes!
	 *
	 * @see https://github.com/stephenharris/Event-Organiser/issues/202
	 */
	public function testExistingVenue()
	{
		$venue = array(
			'name'        => 'Test Venue',
		 	'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
 			'latitude'    => 0,
			'longitude'  => 0,
		);

		$venue_ids = eo_insert_venue( $venue['name'], $venue );
		$this->assertFalse( is_wp_error( $venue_ids ) );

		$venue_ids = eo_insert_venue( $venue['name'], $venue );
		$this->assertTrue( is_wp_error( $venue_ids ) );
		$this->assertEquals( 'term_exists', $venue_ids->get_error_code() );

	}

	/**
	 * When an event is saved, if a new venue fails to create because it already exists
	 * we assign the event the ID of the pre-existing venue. To identify if a duplicate
	 * venue is created we use the returned error code (returned by wp_insert_term()).
	 * This unit test is to check if that error code ever changes!
	 *
	 * @see https://github.com/stephenharris/Event-Organiser/issues/202
	 */
	public function testVenueHasLatLng()
	{
		$venue = array(
			'name'        => 'Test Venue',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longitude'  => 0,
		);

		$venue_ids = eo_insert_venue( $venue['name'], $venue );
		$this->assertFalse( eo_venue_has_latlng( $venue_ids['term_id'] ) );

		$venue = array(
			'name'        => 'Test Venue 2',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0.001,
			'longitude'  => 0,
		);

		$venue_ids = eo_insert_venue( $venue['name'], $venue );
		$this->assertTrue( eo_venue_has_latlng( $venue_ids['term_id'] ) );

		$venue = array(
			'name'        => 'Test Venue 3',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longitude'  => 0.001,
		);

		$venue_ids = eo_insert_venue( $venue['name'], $venue );
		$this->assertTrue( eo_venue_has_latlng( $venue_ids['term_id'] ) );
	}

	/**
	 * Same test as above, but using longtitude rather tha longitude for backwards compatability
	 * @see https://wp-event-organiser.com/forums/topic/incorrect-spelling-of-argument-in-eo_insert_venue/
	 * @see https://github.com/ stephenharris/Event-Organiser/issues/202
	 */
	public function testVenueHasLatLngBackwardsCompatabilityLongitude()
	{
		$venue = array(
			'name'        => 'Test Venue',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longtitude'  => 0,
		);

		$venue_ids = eo_insert_venue( $venue['name'], $venue );
		$this->assertFalse( eo_venue_has_latlng( $venue_ids['term_id'] ) );

		$venue = array(
			'name'        => 'Test Venue 2',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0.001,
			'longtitude'  => 0,
		);

		$venue_ids = eo_insert_venue( $venue['name'], $venue );
		$this->assertTrue( eo_venue_has_latlng( $venue_ids['term_id'] ) );

		$venue = array(
			'name'        => 'Test Venue 3',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longtitude'  => 0.001,
		);

		$venue_ids = eo_insert_venue( $venue['name'], $venue );
		$this->assertTrue( eo_venue_has_latlng( $venue_ids['term_id'] ) );
	}

	public function testInsertLongitude(){

		$venue = array(
			'name'        => 'Test Venue',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longitude'   => 456,
		);
		$venue_id = eo_insert_venue( $venue['name'], $venue );
		$this->assertEquals(456, eo_get_venue_lng($venue_id['term_id']));
	}

	/**
	 * @see https://wp-event-organiser.com/forums/topic/incorrect-spelling-of-argument-in-eo_insert_venue/
	 */
	public function testInsertLongitudeBackwardsCompatability(){

		$venue = array(
			'name'        => 'Test Venue',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longtitude'   => 456,
		);
		$venue_id = eo_insert_venue( $venue['name'], $venue );
		$this->assertEquals(456, eo_get_venue_lng($venue_id['term_id']));
	}

	/**
	 * @see https://wp-event-organiser.com/forums/topic/incorrect-spelling-of-argument-in-eo_insert_venue/
	 */
	public function testInsertLongitudeOverridesLongtitude(){

		$venue = array(
			'name'        => 'Test Venue',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longitude'   => 456,
			'longtitude'   => 789,
		);
		$venue_id = eo_insert_venue( $venue['name'], $venue );
		$this->assertEquals(456, eo_get_venue_lng($venue_id['term_id']));
	}

	public function testUpdateLongitude(){

		$venue = array(
			'name'        => 'Test Venue',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longitude'  => 0,
		);
		$venue_id = eo_insert_venue( $venue['name'], $venue );

		eo_update_venue($venue_id['term_id'],array(
			'longitude' => 123
		));

		$this->assertEquals(123, eo_get_venue_lng($venue_id['term_id']));
	}

	/**
	 * @see https://wp-event-organiser.com/forums/topic/incorrect-spelling-of-argument-in-eo_insert_venue/
	 */
	public function testUpdateLongtitudeBackwardsCompatability(){
		$venue = array(
			'name'        => 'Test Venue',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longitude'  => 0,
		);
		$venue_id = eo_insert_venue( $venue['name'], $venue );

		eo_update_venue($venue_id['term_id'],array(
			'longtitude' => 123
		));

		$this->assertEquals(123, eo_get_venue_lng($venue_id['term_id']));
	}

	/**
	 * @see https://wp-event-organiser.com/forums/topic/incorrect-spelling-of-argument-in-eo_insert_venue/
	 */
	public function testUpdateLongitudeOveridesLongtitude(){
		$venue = array(
			'name'        => 'Test Venue',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longitude'  => 0,
		);
		$venue_id = eo_insert_venue( $venue['name'], $venue );

		eo_update_venue($venue_id['term_id'],array(
			'longitude' => 123,
			'longtitude' => 456,
		));

		$this->assertEquals(123, eo_get_venue_lng($venue_id['term_id']));
	}

	public function testPreInsertVenueFilter()
	{
		add_filter('eventorganiser_pre_insert_venue', array($this, 'pre_insert_venue_callback'));

		$venue1 = array(
			'name'        => 'Test Venue',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'Testville',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longitude'  => 0,
		);
		$venue_ids = eo_insert_venue( $venue1['name'], $venue1 );
		
		$venue1 = eo_get_venue_by( 'id', $venue_ids['term_id'] );
		$this->assertEquals('test-venue-testville', $venue1->slug);

		$venue2 = array(
			'name'        => 'Test Venue',
			'description' => 'Description',
			'address'     => '1 Test Road',
			'city'        => 'AnotherCity',
			'state'       => 'Testas',
			'country'     => 'United States of Tests',
			'latitude'    => 0,
			'longitude'  => 0,
		);

		$venue_ids = eo_insert_venue( $venue2['name'], $venue2 );
		
		$venue2 = eo_get_venue_by( 'id', $venue_ids['term_id'] );
		$this->assertEquals('test-venue-anothercity', $venue2->slug);

		remove_filter('eventorganiser_pre_insert_venue', array($this, 'pre_insert_venue_callback'));
	}

	public function pre_insert_venue_callback($args){
		$args['slug'] = sanitize_title($args['name'] . ' ' . $args['city']);
		return $args;
	}

}
