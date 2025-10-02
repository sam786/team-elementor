(function($){
    /**
     * Core logic for widget
     */
    function initTeamWidget($scope){
    var container = $scope.find('#te-members-container');
    var load_more_btn = $scope.find('#te-load-more');

    if(container.length === 0) return;

    var per_page = parseInt(container.data('per-page')) || 6;
    var img_shape = container.data('shape'); 
    var page = 1;
    var role = '';
    var skills = '';
    var search = '';

    // Create placeholder loader HTML
    function showPlaceholder(count){
        container.html(''); // clear current content
        for(var i=0; i<count; i++){
            var placeholder = `
                <div class="te-member te-placeholder">
                    <div class="te-header">
                        <div class="te-img-placeholder te-shape-` + img_shape + `"></div>
                    </div>
                    <div class="te-details">
                        <h4 class="te-text-placeholder" style="width: 60%;"></h4>
                        <p class="te-text-placeholder" style="width: 40%;"></p>
                        <p class="te-text-placeholder" style="width: 80%;"></p>
                    </div>
                </div>
            `;
            container.append(placeholder);
        }
    }

    function fetch_members(reset=false){
        if(reset){
            page = 1;
            showPlaceholder(per_page); // show placeholders while loading
        }

        $.get(te_widget_vars.rest_url, {
            role: role,
            skills: skills,
            search: search,
            img_shape: img_shape,
            per_page: per_page,
            page: page
        }, function(data){
            if(!data || !data.members || data.members.length === 0){
                if(reset) container.html('<p>No team members found.</p>');
                load_more_btn.hide();
                return;
            }

            if(reset) container.html(''); // clear placeholder on real data

            data.members.forEach(function(member){
                var html = '<div class="te-member">';
                if(member.profile_picture){
                    html += '<div class="te-header">';
                    html += '<img class="te-shape-' + img_shape + '" src="'+member.profile_picture+'" alt="'+member.name+'">';
                    html += '</div>';
                }
                html += '<div class="te-details">';
                html += '<h4>'+member.name+'</h4>';
                if(member.role) html += '<p class="desig">'+member.role+'</p>';
                if(member.skills.length > 0) html += '<p class="skills">Skills: '+member.skills.join(', ')+'</p>';
                if(member.email.length > 0) html += '<p class="mail">'+member.email+'</p>';
                html += '</div>';
                html += '</div>';
                container.append(html);
            });

            // Load More logic
            if(data.current >= data.max_pages){
                load_more_btn.hide();
            } else {
                load_more_btn.show();
            }
        });
    }

    // Initial load
    fetch_members(true);

    // Filters & search
    $scope.find('#te-role-filter, #te-skills-filter').on('change', function(){
        role = $scope.find('#te-role-filter').val();
        skills = $scope.find('#te-skills-filter').val();
        fetch_members(true);
    });

    $scope.find('#te-search-input').on('input', function(){
        search = $scope.find('#te-search-input').val();
        fetch_members(true);
    });

    $scope.find('#te-load-more').click(function(){
        page++;
        fetch_members(false);
    });
}


    var frontend_loaded = false;

    // -------------------------------
    // Elementor Editor
    // -------------------------------
    $(window).on('elementor/frontend/init', function(){
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/team_members_grid.default',
            function($scope){ 
                initTeamWidget($scope); 
                frontend_loaded = true;
            }
        );
    });

    // -------------------------------
    // Frontend (live site)
    // -------------------------------
    $(document).ready(function(){
        // If Elementor editor hasn't initialized this widget, run on the live page
        if(typeof elementorFrontend === 'undefined' || frontend_loaded === false){
            // Find all widgets on the page by wrapper ID or class
            $('.te-team-members-grid').each(function(){
                initTeamWidget($(this));
            });
        }
    });

})(jQuery);
