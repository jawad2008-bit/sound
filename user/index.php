<?php
include('header.php');
?>
	<div class="home">
		<div class="home_slider_container">
			
			<!-- Home Slider -->
			<div class="owl-carousel owl-theme home_slider">
				
				<!-- Slide -->
				<div class="owl-item">
					<div class="background_image" style="background-image:url('/sound/user/uploads/images/home.jpg')"></div>
					<div class="home_container">
						<div class="home_container_inner d-flex flex-column align-items-center justify-content-center">
							<div class="home_content text-center">
									<div class="home_title"><h1>Love is all around</h1></div>
							</div>
						</div>
					</div>
				</div>

				<!-- Slide -->
				<div class="owl-item">
					<div class="background_image" style="background-image:url('/sound/user/uploads/images/pexels-mark-angelo-sampan-738078-1587927.jpg')"></div>

				<!-- <div class="background_image" style="background-image:url(images/index.jpg)"></div> -->
					<div class="home_container">
						<div class="home_container_inner d-flex flex-column align-items-center justify-content-center">
							<div class="home_content text-center">
								<div class="home_title"><h1>New single release</h1></div>
							</div>
						</div>
					</div>
				</div>

				<!-- Slide -->
				<div class="owl-item">
					<div class="background_image" style="background-image:url('/sound/user/uploads/images/pexels-paggiarofrancesco-2111015.jpg')"></div>
				<!-- <div class="background_image" style="background-image:url(images/index.jpg)"></div> -->
					<div class="home_container">
						<div class="home_container_inner d-flex flex-column align-items-center justify-content-center">
							<div class="home_content text-center">
								<div class="home_title"><h1>Listen on Soundcloud</h1></div>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Featured Album -->

	<div class="featured_album">
		<div class="background_image featured_background" style="background-image:url(images/featured.png)"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-6 offset-lg-6">
					<div class="section_title_container">
						<div class="section_subtitle">Events</div>
						<div class="section_title"><h1>Featured Songs</h1></div>
					</div>
				</div>
			</div>
			<div class="row featured_row row-lg-eq-height">

				<!-- Featured Album Image -->
				<div class="col-md-6">
					<div class="featured_album_image">
						<div class="image_overlay"></div>
						<div class="background_image" style="background-image:url('/sound/user/uploads/images/featured_album.jpg')"></div>
					</div>
				</div>

				<!-- Featured Album Player -->
				<div class="col-md-6 featured_album_col">
					<div class="featured_album_player_container d-flex flex-column align-items-start justify-content-center">
						<div class="featured_album_player">
							<div class="featured_album_title_bar d-flex flex-row align-items-center justify-content-start">
								<div class="featured_album_title_container">
									<div class="featured_album_artist">ED Sheran & Dua Lipa</div>
								</div>
							</div>
							<div id="jplayer_1" class="jp-jplayer"></div>
							<div id="jp_container_1" class="jp-audio" role="application" aria-label="media player">
								<div class="jp-type-playlist">
									<div class="jp-playlist">
										<ul>
											<li></li>
										</ul>
									</div>
									<div class="player_details d-flex flex-row align-items-center justify-content-start">
										<div class="jp-details">
											<div>playing</div>
											<div class="jp-title" aria-label="title">&nbsp;</div>
										</div>
										<div class="jp-controls-holder ml-auto">
											<button class="jp-play" tabindex="0"></button>
										</div>
									</div>
									<div class="player_controls">
										<div class="jp-gui jp-interface d-flex flex-row align-items-center justify-content-start">
											<div class="jp-controls-holder time_controls d-flex flex-row align-items-center justify-content-start">
												<div><div class="jp-current-time" role="timer" aria-label="time">&nbsp;</div></div>
												<div class="jp-progress">
													<div class="jp-seek-bar">
														<div class="jp-play-bar"></div>
													</div>
												</div>
												<div><div class="jp-duration ml-auto" role="timer" aria-label="duration">&nbsp;</div></div>
											</div>
											<div class="jp-volume-controls d-flex flex-row align-items-center justify-content-start ml-auto">
												<button class="jp-mute" tabindex="0"></button>
												<div class="jp-volume-bar">
													<div class="jp-volume-bar-value"></div>
												</div>
											</div>
										</div>
									</div>
									<div class="jp-no-solution">
										<span>Update Required</span>
										To play the media you will need to either update your browser to a recent version or update your <a href="http://get.adobe.com/flashplayer/" target="_blank">Flash plugin</a>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Shows -->

	<div class="shows">
		<div class="container">
			<div class="row" style="z-index:10;">
				<div class="col">
					<div class="section_title_container">
						<div class="section_subtitle">Events</div>

						
						<div class="section_title"><h1>Upcoming Shows</h1></div>
						
					</div>
				</div>
			</div>
			<div class="row shows_row">
				
				<!-- Shows List -->
				<div class="col-lg-8 order-lg-1 order-2 shows_list_col">
					<br><br>
<div class="shows_list_container">
    <ul class="shows_list">

        <!-- Show -->
        <li class="d-flex flex-row align-items-center justify-content-start">
            <div><div class="show_date">18/07</div></div>
            <div class="show_info d-flex flex-md-row flex-column align-items-md-center align-items-start justify-content-md-start justify-content-center">
                <div class="show_name"><a href="#">Electric Castle Festival</a></div>
                <div class="show_location">Cluj, Romania</div>
            </div>
            <div class="ml-auto">
                <div class="show_shop trans_200">
                    <a href="buytickets.php?event=Electric%20Castle%20Festival&location=Cluj,%20Romania">Buy Tickets</a>
                </div>
            </div>
        </li>

        <li class="d-flex flex-row align-items-center justify-content-start">
            <div><div class="show_date">20/07</div></div>
            <div class="show_info d-flex flex-md-row flex-column align-items-md-center align-items-start justify-content-md-start justify-content-center">
                <div class="show_name"><a href="#">Ultra Music Festival</a></div>
                <div class="show_location">Miami, USA</div>
            </div>
            <div class="ml-auto">
                <div class="show_shop trans_200">
                    <a href="buytickets.php?event=Ultra%20Music%20Festival&location=Miami,%20USA">Buy Tickets</a>
                </div>
            </div>
        </li>

        <li class="d-flex flex-row align-items-center justify-content-start">
            <div><div class="show_date">03/08</div></div>
            <div class="show_info d-flex flex-md-row flex-column align-items-md-center align-items-start justify-content-md-start justify-content-center">
                <div class="show_name"><a href="#">Untold Festival</a></div>
                <div class="show_location">Cluj, Romania</div>
            </div>
            <div class="ml-auto">
                <div class="show_shop trans_200">
                    <a href="buytickets.php?event=Untold%20Festival&location=Cluj,%20Romania">Buy Tickets</a>
                </div>
            </div>
        </li>

        <li class="d-flex flex-row align-items-center justify-content-start">
            <div><div class="show_date">11/08</div></div>
            <div class="show_info d-flex flex-md-row flex-column align-items-md-center align-items-start justify-content-md-start justify-content-center">
                <div class="show_name"><a href="#">Sun Kissed Festival</a></div>
                <div class="show_location">Paris, France</div>
            </div>
            <div class="ml-auto">
                <div class="show_shop trans_200">
                    <a href="buytickets.php?event=Sun%20Kissed%20Festival&location=Paris,%20France">Buy Tickets</a>
                </div>
            </div>
        </li>

        <li class="d-flex flex-row align-items-center justify-content-start">
            <div><div class="show_date">25/08</div></div>
            <div class="show_info d-flex flex-md-row flex-column align-items-md-center align-items-start justify-content-md-start justify-content-center">
                <div class="show_name"><a href="#">Vikings Festival</a></div>
                <div class="show_location">Oslo, Norway</div>
            </div>
            <div class="ml-auto">
                <div class="show_shop trans_200">
                    <a href="buytickets.php?event=Vikings%20Festival&location=Oslo,%20Norway">Buy Tickets</a>
                </div>
            </div>
        </li>

    </ul>
</div>
</div>

				<!-- Shows Image -->
				<div class="col-lg-4 order-lg-2 order-1">
					<div class="shows_image">
						<div class="image_overlay"></div>
						<img src="/sound/user/uploads/images/shows.jpg" alt="https://unsplash.com/@anthonydelanoix">
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Artist -->

	<div class="artist">
		<div class="container">
			<div class="row">

				<!-- Artist Image -->
				<div class="col-lg-4 artist_image_col">
					<div class="artist_image">
						<br><br><br><br><br><br><br><br><br><br><br><br>
					<img src="/sound/user/uploads/images/alan.png" alt="Atif Aslam">

					<!-- <img src="images/atif.png" alt=""> -->
					</div>
				</div>

				<!-- Artist Content -->
				<div class="col-lg-7 offset-lg-1">
					<div class="artist_content">
						<div class="section_title_container">
							<div class="section_title"><h1>The Artist</h1></div>
						<div class="section_subtitle">Alan Walker</div>

						</div>
						<div class="artist_text">
							<p>Alan Walker is a British-Norwegian DJ and music producer, best known for his breakthrough single Faded, which became a global hit and catapulted him to international fame. Born in 1997 in Northampton, England, and raised in Bergen, Norway, Alan taught himself music production by watching tutorials online. His signature style combines melodic, emotional soundscapes with powerful electronic beats, creating tracks that resonate deeply with listeners. With his iconic hoodie and face mask, he has crafted a mysterious and relatable image that connects him with millions of fans worldwide.
							<p>Over the years, he’s released many hits, performed at major festivals, and built a strong fan community called “Walkers.” His music blends hope and emotion, and he continues to push boundaries in electronic dance music.</p>
						</div>
						<!-- <div class="artist_sig"><img src="sound/user/uploads/images/atif.png" alt=""></div> -->

						<div class="single_player_container d-flex flex-column align-items-start justify-content-center">
							<div class="single_player">
								<div id="jplayer_2" class="jp-jplayer"></div>
								<div id="jp_container_2" class="jp-audio" role="application" aria-label="media player">
									<div class="jp-type-single">
										<div class="player_details d-flex flex-row align-items-center justify-content-start">
											<div class="jp-details">
												<div>playing</div>
												<div class="jp-title" aria-label="title">&nbsp;</div>

											</div>
											<div class="jp-controls-holder ml-auto">
												<button class="jp-play" tabindex="0"></button>
											</div>
										</div>
										<div class="player_controls">
											<div class="jp-gui jp-interface d-flex flex-row align-items-center justify-content-start">
												<div class="jp-controls-holder time_controls d-flex flex-row align-items-center justify-content-start">
													<div><div class="jp-current-time" role="timer" aria-label="time">&nbsp;</div></div>
													<div class="jp-progress">
														<div class="jp-seek-bar">
															<div class="jp-play-bar"></div>
														</div>
													</div>
													<div><div class="jp-duration ml-auto" role="timer" aria-label="duration">&nbsp;</div></div>
												</div>
												<div class="jp-volume-controls d-flex flex-row align-items-center justify-content-start ml-auto">
													<button class="jp-mute" tabindex="0"></button>
													<div class="jp-volume-bar">
														<div class="jp-volume-bar-value"></div>
													</div>
												</div>
											</div>
										</div>
										<div class="jp-no-solution">
											<span>Update Required</span>
											To play the media you will need to either update your browser to a recent version or update your <a href="http://get.adobe.com/flashplayer/" target="_blank">Flash plugin</a>
										</div>
									</div>
								</div>

							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Extra -->

	<div class="extra">
		<div class="extra_container">
			<!-- <div class="background_image" style="background-image:url('/sound/user/uploads/imagesimages/extra.jpg)"></div>
			  -->
			<div class="background_image" style="background-image:url('/sound/user/uploads/images/extra.jpg');"></div>

			<div class="container">
				<div class="row">
					<div class="col-lg-9">
						<div class="extra_content d-flex flex-column align-items-start justify-content-center">
							<div class="extra_title"><h1>Get your tickets now!</h1></div>
							<div class="extra_text">
								<p><p>Don’t wait until it’s too late — grab your tickets now and get ready to experience an unforgettable night filled with music, energy, and memories that will last a lifetime. Join us and be part of something truly special!</p>
</p>
							</div>
							<div class="extra_button"><a href="buytickets.php">Buy Now</a></div>
						</div>
					</div>
				</div>
			</div>		
		</div>
	</div>

<?php
include('footer.php');
?>