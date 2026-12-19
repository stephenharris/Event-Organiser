module.exports = function(grunt) {

    require('load-grunt-tasks')(grunt);

    // Project configuration.
    grunt.initConfig({
        pkg: grunt.file.readJSON('package.json'),

        gitinfo: {
            commands: {
                'local.tag.current.name': ['name-rev', '--tags', '--name-only', 'HEAD'],
                'local.tag.current.nameLong': ['describe', '--tags', '--long']
            }
        },

        uglify: {
            options: {
                compress: {
                    global_defs: {
                        "EO_SCRIPT_DEBUG": false
                    },
                    dead_code: true
                },
                banner: '/*! <%= pkg.name %> <%= gitinfo.local.tag.current.nameLong %> <%= grunt.template.today("yyyy-mm-dd HH:MM") %> */\n'
            },
            build: {
                files: [{
                    expand: true, // Enable dynamic expansion.
                    src: ['js/*.js', '!js/*.min.js', '!js/qtip2.js', '!js/inline-help.js', '!js/eventorganiser-pointer.js'], // Actual pattern(s) to match.
                    ext: '.min.js', // Dest filepaths will have this extension.
                }]
            }
        },

        jshint: {
            options: {
                reporter: require('jshint-stylish'),
                globals: {
                    "EO_SCRIPT_DEBUG": false,
                },
                '-W099': true, //Mixed spaces and tabs
                '-W083': true, //TODO Fix functions within loop
                '-W082': true, //Todo Function declarations should not be placed in blocks
                '-W020': true, //Read only - error when assigning EO_SCRIPT_DEBUG a value.
            },
            build: ['Gruntfile.js'],
            code: ['js/*.js', '!js/*.min.js', '!*/moment.js', '!*/time-picker.js', '!*/jquery-ui-eo-timepicker.js', '!*/fullcalendar.js', '!*/venues.js', '!*/qtip2.js']
        },

        cssjanus: {
            core: {
                options: {
                    swapLtrRtlInUrl: false,
                    processContent: function(src) {
                        return src.replace(/url\((.+?)\.css\)/g, 'url($1-rtl.css)');
                    }
                },
                expand: true,
                ext: '-rtl.css',
                src: ['css/*.css', '!**/*.min.css', '!**/*-rtl.css', '!**/fullcalendar.css']
            }
        },

        cssmin: {
            minify: {
                expand: true,
                src: ['css/*.css', '!**/*.min.css'],
                ext: '.min.css',
                extDot: 'last'
            }
        },

        compress: {
            //Compress build/event-organiser
            main: {
                options: {
                    mode: 'zip',
                    archive: './dist/event-organiser.zip'
                },
                expand: true,
                cwd: 'dist/event-organiser/',
                src: ['**/*'],
                dest: 'event-organiser/'
            },
            version: {
                options: {
                    mode: 'zip',
                    archive: './dist/event-organiser-<%= gitinfo.local.tag.current.name %>.zip'
                },
                expand: true,
                cwd: 'dist/event-organiser/',
                src: ['**/*'],
                dest: 'event-organiser/'
            }
        },

        clean: {
            main: ['dist/event-organiser'], //Clean up build folder
            css: ['css/*.min.css', 'css/*-rtl.css'],
            js: ['js/*.min.js'],
            i18n: ['languages/*.mo', 'languages/*.pot']
        },

        copy: {
            // Copy the plugin to a versioned release directory
            main: {
                src: [
                    '**',
                    '!*.xml', '!*.log', //any config/log files
                    '!node_modules/**', '!Gruntfile.js', '!package.json', '!package-lock.json', //npm/Grunt
                    '!assets/**', //wp-org assets
                    '!dist/**', //build directory
                    '!.git/**', //version control
                    '!docker/**', '!docker-compose.yml', //docker
                    '!tests/**', '!bin/**', '!phpunit.xml', //unit test
                    '!features/**', '!behat.yml', '!failed-scenerios/**', //behat test
                    '!vendor/**', '!composer.lock', '!composer.phar', '!composer.json', //composer
                    '!.*', '!**/*~', //hidden files
                    '!CONTRIBUTING.md',
                    '!readme.md',
                    '!phpcs.xml', '!phpmd.xml', //CodeSniffer & Mess Detector
                    '!css/images/**/*.xcf', //source images
                ],
                dest: 'dist/event-organiser/',
                options: {
                    processContentExclude: ['**/*.{png,gif,jpg,ico,mo}'],
                    processContent: function(content, srcpath) {
                        if (srcpath == 'readme.txt' || srcpath == 'event-organiser.php') {
                            if (grunt.config.get('gitinfo').local.tag.current.name !== 'undefined') {
                                content = content.replace('{{version}}', grunt.config.get('gitinfo').local.tag.current.name);
                            } else {
                                content = content.replace('{{version}}', grunt.config.get('gitinfo').local.tag.current.nameLong);
                            }
                        }
                        return content;
                    },
                },
            }
        },

        wp_readme_to_markdown: {
            convert: {
                files: {
                    'readme.md': 'readme.txt'
                },
                options: {
                    'screenshot_url': 'assets/{screenshot}.png'
                }
            }
        },

        wp_deploy: {
            deploy: {
                options: {
                    svn_user: 'jenkinspress',
                    plugin_slug: 'event-organiser',
                    build_dir: 'dist/event-organiser/',
                    assets_dir: 'assets/',
                    max_buffer: 1024 * 1024,
                    skip_confirmation: true
                },
            }
        },

        po2mo: {
            files: {
                src: 'languages/*.po',
                expand: true,
            },
        },

        pot: {
            options: {
                text_domain: 'eventorganiser',
                dest: 'languages/',
                msgmerge: true,
                keywords: [
										'__:1',
                    '_e:1',
                    '_x:1,2c',
                    'esc_html__:1',
                    'esc_html_e:1',
                    'esc_html_x:1,2c',
                    'esc_attr__:1',
                    'esc_attr_e:1',
                    'esc_attr_x:1,2c',
                    '_ex:1,2c',
                    '_n:1,2,4d',
                    '_nx:1,2,4c',
                    '_n_noop:1,2',
                    '_nx_noop:1,2,3c',
                    'ngettext:1,2'
                ],
            },
            files: {
                src: [
                    '**/*.php',
                    '!node_modules/**',
                    '!dist/**',
                    '!docker/**',
                    '!tests/**',
                    '!vendor/**',
                    '!*~'
                ],
                expand: true,
            }
        },
    });

    grunt.registerMultiTask('po2mo', 'Compile .po files into binary .mo files with msgfmt.', function() {
        var execFileSync = require('child_process').execFileSync;
        var options = this.options({
            deleteSrc: false
        });

        this.files.forEach(function(file) {
            var source = file.src[0];
            var destination = file.dest.replace(/\.po$/, '.mo');

            grunt.file.write(destination, '');
            execFileSync('msgfmt', ['-o', destination, source], { stdio: 'inherit' });

            if (options.deleteSrc) {
                grunt.file.delete(source);
            }
        });
    });

    grunt.registerTask('test', ['jshint']);

    grunt.registerTask('test_build', ['gitinfo', 'clean', 'uglify', 'cssjanus', 'cssmin', 'copy']);

    grunt.registerTask('build', ['gitinfo', 'test', 'clean', 'uglify', 'cssjanus', 'cssmin', 'pot', 'po2mo', 'wp_readme_to_markdown', 'copy']);

    grunt.registerTask('deploy', ['checkbranch:master', 'build', 'wp_deploy']);

};
