	<div class="card bg-transparent border-0 text-center">
					<div class="card-img">
                        @if ($member->image !='')
						<img loading="lazy" decoding="async" src="{{ asset('storage/'.$member->image) }}" alt="Scarlet Pena"
                         class="rounded w-100" width="300" height="332"style=" height:332px;" >
                        @endif

                        @if ($member->fb_url !='' || $member->x_url !="" || $member->in_url !="")


						<ul class="card-social list-inline">
                            @if ($member->fb_url !='')

							<li class="list-inline-item"><a class="facebook" target="_blank"  href="{{ $member->fb_url }}"><i class="fab fa-facebook"></i></a>
							</li>

                            @endif

                            @if ($member->x_url !='')

							<li class="list-inline-item"><a class="x" target="_blank" href="{{$member->x_url}}"><i class="fab fa-x-twitter"></i></a>
							</li>

                            @endif

                            @if ($member->in_url !='')

							<li class="list-inline-item"><a class="instagram" target="_blank" href="{{ $member->in_url }}"><i class="fab fa-instagram"></i></a>
							</li>

                            @endif

						</ul>
                             @endif


					</div>
					<div class="card-body">
						<h3>{{ $member->name }}</h3>
						<p>{{ $member->designation }}</p>
					</div>
				</div>
