<?php /* Template Name: eventpage */ ?>
<?php 
get_header(); 
$clientToken ='JFJHYWMUTR6UIG6MFHI2' ;
$url = 'https://private-anon-8980cbc391-eventbriteapiv3public.apiary-proxy.com/v3/events/?token='.$clientToken;
$result = file_get_contents($url);
$EventsList = json_decode($result, true);


function sortFunction( $a, $b ) {
           return strtotime($a['start']['local']) - strtotime($b['start']['local']);
}
uasort($EventsList['events'], "sortFunction");


?>

<script type="text/javascript">
$(document).ready(function() {
    var today = new Date();
    //alert(today);
    $('#calendar').fullCalendar({
      header: {
        left: 'prev,next',
        center: 'title',

      },
      defaultDate: today,
      navLinks: true, // can click day/week names to navigate views
      editable: true,
      eventLimit: true, // allow "more" link when too many events
      events: [
      <?php for ($j=0; $j <= 10 ; $j++) {
      	$Data = $EventsList['events'][$j];?>
	        {
	          title: 'All Day Event',
	          start: '2018-03-01'
	        }
	   <?php } ?>
      ]
    });
});
</script>

<div id="wrap">    
    
    
	<section id="intro" class="eventBanner">
		<div class="intro-container">
			<div class="carousel-background"><img src="<?php echo bloginfo('template_url'); ?>/assets/img/event-slider-img.jpg" alt="" class="img-responsive" /></div>
			<div class="MobileSlider"></div>    
			<div class="carousel-container">
			  <div class="carousel-contents container">
				<h1><span>A</span><br/><span>GREAT</span><br/><span>cause</span></h1>
			  </div>    
			</div>
		</div>
	</section><!-- #intro -->

 <main id="main">
    <!--==========================
      Event List heading and Calendar Section
    ============================-->
    <section id="about" class="AboutSec evenList">
		  <div class="container">
			<header class="section-header wow fadeInDown">
			  <h3 class="wow fadeInUp">upcoming events</h3>
			</header>
		  </div>
    </section><!-- #Event List heading and Calendar -->

    <!--==========================
      Event List - 02
    ============================-->
    <section id="services" class="serviceSec evenListMain">
	
      <div class="container">
      	
      	<?php 
		$count = 1;
      	foreach ($EventsList['events'] as $EventsListSingle) { 
      		$i = $count;
      		if($count > 3 ){
      			continue;
      		}
				$Data = $EventsListSingle;
				$DataEvents = array
						  (
							  array("Name",$Data['name']['text']),
							  array("Description",$Data['description']['text']),
							  array("Start",$Data['start']['local']),
							  array("End",$Data['end']['local']),
							  array("TicketURL",$Data['url']),
							  array("Image",$Data['logo']['url']),
							  array("width",$Data['logo']['original']['width']),
							  array("height",$Data['logo']['original']['height'])

						  );
		$count++; 		
				
				$time=strtotime($DataEvents[2][1]);
				$month=date("F",$time);
				$year=date("Y",$time);
				// print_r(array_sort($DataEvents[2][1],SORT_NUMERIC));
				//$val = asort($Data['start']);
				//$var = asort($year);
				//print_r($var);
			//	print_r(asort($Data['start']));
				//rsort($year);
				//$var = array_multisort($Data['start'], SORT_DESC);
			?>
			<div class="EventContainer">
				<div class="col-12 offset-0 col-sm-12 offset-sm-0 col-md-10 offset-md-1 col-lg-10 offset-lg-1 EventWrapper">
				
					<h1><?php echo $DataEvents[0][1]; ?> - <?php echo $month;?> <?php echo $year;?> </h1>
					
					<div class="row nomargin">
						<div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 eventImg order-12">
							<div class="eventImgInner" style="background-image: url('<?php echo $DataEvents[5][1]; ?>');">&nbsp;</div>
						</div>
						<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 eventContent">
							<div class="eventContentInner">
								<p><?php echo substr($DataEvents[1][1], 0, 300); ?> </p>
								<button class="btn btn-default" id="eventMore_<?php echo $i; ?>" onclick="Eventdata('<?php echo $i; ?>');">See More</button>
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 offset-0 col-sm-12 offset-sm-0 col-md-10 offset-md-1 col-lg-10 offset-lg-1 EventDropDown" id="EventDropDown_<?php echo $i; ?>">
					<div class="row EventDropDownInner">
						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
							<h3>date and time</h3>
							<p><?php $date = date('d/m/Y H:i', strtotime($DataEvents[2][1])); echo $date; ?> 
							   - <?php $date = date('H:i', strtotime($DataEvents[3][1])); echo $date; ?> </p>
						</div>
						<div class="col-xs-12 col-sm-6 col-md-6 col-lg-6">
							<h3>location</h3>
							<p>10 The Street, Worthing, BN11 1AA</p>
						</div>
					</div>
					<h3>description</h3>
					<p><?php echo $DataEvents[1][1]; ?> </p>
					<h3>agenda</h3>
					<ol>
						<li>Lorem ipsum dolor sit amet, consectetur adipiscing elit</li>
						<li>Lorem ipsum dolor sit amet, consectetur adipiscing elit</li>
						<li>Lorem ipsum dolor sit amet, consectetur adipiscing elit</li>
						<li>Lorem ipsum dolor sit amet, consectetur adipiscing elit</li>
						<li>Lorem ipsum dolor sit amet, consectetur adipiscing elit</li>
					</ol>
					<a href='<?php echo $DataEvents[4][1]; ?>' target="_blank"><button class="btn btn-default">Tickets</button></a>
				</div>
			</div>
		<?php } ?>
		<!-- <div class="EventContainer">
			<div class="col-12 offset-0 col-sm-12 offset-sm-0 col-md-10 offset-md-1 col-lg-10 offset-lg-1 EventWrapper">
				<h1>soonest event title - january 2018</h1>
				<div class="row nomargin">
					<div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 eventImg order-12">
						<div class="eventImgInner">&nbsp;</div>
					</div>
					<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 eventContent">
						<div class="eventContentInner">
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis. </p>
							<button class="btn btn-default">See More</button>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="EventContainer">
			<div class="col-12 offset-0 col-sm-12 offset-sm-0 col-md-10 offset-md-1 col-lg-10 offset-lg-1 EventWrapper">
				<h1>soonest event title - january 2018</h1>
				<div class="row nomargin">
					<div class="col-xs-12 col-sm-6 col-md-8 col-lg-8 eventImg order-12">
						<div class="eventImgInner">&nbsp;</div>
					</div>
					<div class="col-xs-12 col-sm-6 col-md-4 col-lg-4 eventContent">
						<div class="eventContentInner">
							<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Quis ipsum suspendisse ultrices gravida. Risus commodo viverra maecenas accumsan lacus vel facilisis. </p>
							<button class="btn btn-default">See More</button>
						</div>
					</div>
				</div>
			</div>
		</div> -->

	  </div>
		<div class="BlueRectanglebottom"></div>
		<div class="PinkRectanglebottom"></div>
		<div class="BlueRectanglesmallbottom"></div>
    </section><!-- #services -->

   <!--==========================
      Event List heading and Calendar Section
    ============================-->
    <section id="about" class="AboutSec evenList">
		<div class="BlueRectangle"></div>
		<div class="PinkRectangle"></div>
		  <div class="container">
		  	<div class="eventCalendar">
				<h2>our events calendar</h2>
				<div id='calendar'></div>
			</div>
		  </div>
    </section><!-- #Event List heading and Calendar -->

    <!--==========================
      Facts Section
    ============================-->
    <?php /*?><section id="facts" class="factsSec nopadding">
		<div class="PinkRectangle"></div>
		<div class="PinkRectangle right"></div>
		<div class="container">
			<div class="buttonDiv"><button class="btn btn-default">SEE MORE</button></div>
		</div>
    </section><?php */?><!-- #facts -->

    <!--==========================
      Contact Section
    ============================-->
    <section id="contact"  class="contactSec">
		<div class="BlueRectangle"></div>
		<div class="PinkRectangle"></div>
		<div class="PinkRectangle right"></div>
	    <div class="container">
			<div class="contact-info">
				<h2>KEEP UP TO DATE</h2>
				<div class="row">
					<div class="subscribeFtBox">
						<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt</p>
						   <input type="text" class="form-control" placeholder="Email address" />
						   <button class="btn btn-default">Subscribe Now</button>
						</p>

					</div>
				</div>
			</div>
		</div>
		<div class="footerLogo"><img src="<?php echo bloginfo('template_url'); ?>/assets/img/footer-logo.png" class="img-responsive" />
    </section><!-- #Contact -->

  </main>

<div class="clear"></div>

</div>

	
<?php get_footer(); ?>