import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
import components879fec from './components'
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/demo/admin',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin'
 */
    const dashboardForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: dashboard.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin'
 */
        dashboardForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin'
 */
        dashboardForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    dashboard.form = dashboardForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/wilayah'
 */
export const territory = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: territory.url(options),
    method: 'get',
})

territory.definition = {
    methods: ["get","head"],
    url: '/demo/admin/wilayah',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/wilayah'
 */
territory.url = (options?: RouteQueryOptions) => {
    return territory.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/wilayah'
 */
territory.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: territory.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/wilayah'
 */
territory.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: territory.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/wilayah'
 */
    const territoryForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: territory.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/wilayah'
 */
        territoryForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: territory.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/wilayah'
 */
        territoryForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: territory.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    territory.form = territoryForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/standar'
 */
export const standards = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: standards.url(options),
    method: 'get',
})

standards.definition = {
    methods: ["get","head"],
    url: '/demo/admin/standar',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/standar'
 */
standards.url = (options?: RouteQueryOptions) => {
    return standards.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/standar'
 */
standards.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: standards.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/standar'
 */
standards.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: standards.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/standar'
 */
    const standardsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: standards.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/standar'
 */
        standardsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: standards.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/standar'
 */
        standardsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: standards.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    standards.form = standardsForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tinjauan'
 */
export const review = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: review.url(options),
    method: 'get',
})

review.definition = {
    methods: ["get","head"],
    url: '/demo/admin/tinjauan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tinjauan'
 */
review.url = (options?: RouteQueryOptions) => {
    return review.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tinjauan'
 */
review.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: review.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tinjauan'
 */
review.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: review.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tinjauan'
 */
    const reviewForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: review.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tinjauan'
 */
        reviewForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: review.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tinjauan'
 */
        reviewForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: review.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    review.form = reviewForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/konfigurasi'
 */
export const configurations = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: configurations.url(options),
    method: 'get',
})

configurations.definition = {
    methods: ["get","head"],
    url: '/demo/admin/konfigurasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/konfigurasi'
 */
configurations.url = (options?: RouteQueryOptions) => {
    return configurations.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/konfigurasi'
 */
configurations.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: configurations.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/konfigurasi'
 */
configurations.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: configurations.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/konfigurasi'
 */
    const configurationsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: configurations.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/konfigurasi'
 */
        configurationsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: configurations.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/konfigurasi'
 */
        configurationsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: configurations.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    configurations.form = configurationsForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/instrumen'
 */
export const instrument = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: instrument.url(options),
    method: 'get',
})

instrument.definition = {
    methods: ["get","head"],
    url: '/demo/admin/instrumen',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/instrumen'
 */
instrument.url = (options?: RouteQueryOptions) => {
    return instrument.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/instrumen'
 */
instrument.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: instrument.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/instrumen'
 */
instrument.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: instrument.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/instrumen'
 */
    const instrumentForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: instrument.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/instrumen'
 */
        instrumentForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: instrument.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/instrumen'
 */
        instrumentForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: instrument.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    instrument.form = instrumentForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/respons'
 */
export const responses = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: responses.url(options),
    method: 'get',
})

responses.definition = {
    methods: ["get","head"],
    url: '/demo/admin/respons',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/respons'
 */
responses.url = (options?: RouteQueryOptions) => {
    return responses.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/respons'
 */
responses.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: responses.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/respons'
 */
responses.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: responses.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/respons'
 */
    const responsesForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: responses.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/respons'
 */
        responsesForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: responses.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/respons'
 */
        responsesForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: responses.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    responses.form = responsesForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/laporan'
 */
export const reports = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reports.url(options),
    method: 'get',
})

reports.definition = {
    methods: ["get","head"],
    url: '/demo/admin/laporan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/laporan'
 */
reports.url = (options?: RouteQueryOptions) => {
    return reports.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/laporan'
 */
reports.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reports.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/laporan'
 */
reports.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: reports.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/laporan'
 */
    const reportsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: reports.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/laporan'
 */
        reportsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reports.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/laporan'
 */
        reportsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reports.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    reports.form = reportsForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/ekspor'
 */
export const exportQueue = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportQueue.url(options),
    method: 'get',
})

exportQueue.definition = {
    methods: ["get","head"],
    url: '/demo/admin/ekspor',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/ekspor'
 */
exportQueue.url = (options?: RouteQueryOptions) => {
    return exportQueue.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/ekspor'
 */
exportQueue.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: exportQueue.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/ekspor'
 */
exportQueue.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: exportQueue.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/ekspor'
 */
    const exportQueueForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: exportQueue.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/ekspor'
 */
        exportQueueForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: exportQueue.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/ekspor'
 */
        exportQueueForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: exportQueue.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    exportQueue.form = exportQueueForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/pengguna'
 */
export const users = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: users.url(options),
    method: 'get',
})

users.definition = {
    methods: ["get","head"],
    url: '/demo/admin/pengguna',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/pengguna'
 */
users.url = (options?: RouteQueryOptions) => {
    return users.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/pengguna'
 */
users.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: users.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/pengguna'
 */
users.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: users.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/pengguna'
 */
    const usersForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: users.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/pengguna'
 */
        usersForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: users.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/pengguna'
 */
        usersForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: users.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    users.form = usersForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/audit'
 */
export const audit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: audit.url(options),
    method: 'get',
})

audit.definition = {
    methods: ["get","head"],
    url: '/demo/admin/audit',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/audit'
 */
audit.url = (options?: RouteQueryOptions) => {
    return audit.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/audit'
 */
audit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: audit.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/audit'
 */
audit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: audit.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/audit'
 */
    const auditForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: audit.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/audit'
 */
        auditForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: audit.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/audit'
 */
        auditForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: audit.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    audit.form = auditForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tindak-lanjut'
 */
export const follow = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: follow.url(options),
    method: 'get',
})

follow.definition = {
    methods: ["get","head"],
    url: '/demo/admin/tindak-lanjut',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tindak-lanjut'
 */
follow.url = (options?: RouteQueryOptions) => {
    return follow.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tindak-lanjut'
 */
follow.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: follow.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tindak-lanjut'
 */
follow.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: follow.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tindak-lanjut'
 */
    const followForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: follow.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tindak-lanjut'
 */
        followForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: follow.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/tindak-lanjut'
 */
        followForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: follow.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    follow.form = followForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen'
 */
export const components = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: components.url(options),
    method: 'get',
})

components.definition = {
    methods: ["get","head"],
    url: '/demo/admin/komponen',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen'
 */
components.url = (options?: RouteQueryOptions) => {
    return components.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen'
 */
components.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: components.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen'
 */
components.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: components.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen'
 */
    const componentsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: components.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen'
 */
        componentsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: components.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/demo/admin/komponen'
 */
        componentsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: components.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    components.form = componentsForm
/**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
export const territoryOptions = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: territoryOptions.url(options),
    method: 'get',
})

territoryOptions.definition = {
    methods: ["get","head"],
    url: '/demo/admin/wilayah-opsi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
territoryOptions.url = (options?: RouteQueryOptions) => {
    return territoryOptions.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
territoryOptions.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: territoryOptions.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
territoryOptions.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: territoryOptions.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
    const territoryOptionsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: territoryOptions.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
        territoryOptionsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: territoryOptions.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DemoTerritoryOptionsController::__invoke
 * @see app/Http/Controllers/DemoTerritoryOptionsController.php:12
 * @route '/demo/admin/wilayah-opsi'
 */
        territoryOptionsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: territoryOptions.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    territoryOptions.form = territoryOptionsForm
/**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
export const instrumentPreview = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: instrumentPreview.url(args, options),
    method: 'get',
})

instrumentPreview.definition = {
    methods: ["get","head"],
    url: '/demo/admin/instrumen-draf/{version}',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
instrumentPreview.url = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { version: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { version: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    version: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        version: typeof args.version === 'object'
                ? args.version.id
                : args.version,
                }

    return instrumentPreview.definition.url
            .replace('{version}', parsedArgs.version.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
instrumentPreview.get = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: instrumentPreview.url(args, options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
instrumentPreview.head = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: instrumentPreview.url(args, options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
    const instrumentPreviewForm = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: instrumentPreview.url(args, options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
        instrumentPreviewForm.get = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: instrumentPreview.url(args, options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DemoInstrumentPreviewController::__invoke
 * @see app/Http/Controllers/DemoInstrumentPreviewController.php:11
 * @route '/demo/admin/instrumen-draf/{version}'
 */
        instrumentPreviewForm.head = (args: { version: number | { id: number } } | [version: number | { id: number } ] | number | { id: number }, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: instrumentPreview.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    instrumentPreview.form = instrumentPreviewForm
/**
 * @see routes/admin.php:30
 * @route '/demo/admin/bagikan/{token}'
 */
export const share = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: share.url(args, options),
    method: 'get',
})

share.definition = {
    methods: ["get","head"],
    url: '/demo/admin/bagikan/{token}',
} satisfies RouteDefinition<["get","head"]>

/**
 * @see routes/admin.php:30
 * @route '/demo/admin/bagikan/{token}'
 */
share.url = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { token: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    token: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        token: args.token,
                }

    return share.definition.url
            .replace('{token}', parsedArgs.token.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
 * @see routes/admin.php:30
 * @route '/demo/admin/bagikan/{token}'
 */
share.get = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: share.url(args, options),
    method: 'get',
})
/**
 * @see routes/admin.php:30
 * @route '/demo/admin/bagikan/{token}'
 */
share.head = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: share.url(args, options),
    method: 'head',
})

    /**
 * @see routes/admin.php:30
 * @route '/demo/admin/bagikan/{token}'
 */
    const shareForm = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: share.url(args, options),
        method: 'get',
    })

            /**
 * @see routes/admin.php:30
 * @route '/demo/admin/bagikan/{token}'
 */
        shareForm.get = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: share.url(args, options),
            method: 'get',
        })
            /**
 * @see routes/admin.php:30
 * @route '/demo/admin/bagikan/{token}'
 */
        shareForm.head = (args: { token: string | number } | [token: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: share.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    share.form = shareForm
const admin = {
    dashboard: Object.assign(dashboard, dashboard),
territory: Object.assign(territory, territory),
standards: Object.assign(standards, standards),
review: Object.assign(review, review),
configurations: Object.assign(configurations, configurations),
instrument: Object.assign(instrument, instrument),
responses: Object.assign(responses, responses),
reports: Object.assign(reports, reports),
exportQueue: Object.assign(exportQueue, exportQueue),
users: Object.assign(users, users),
audit: Object.assign(audit, audit),
follow: Object.assign(follow, follow),
components: Object.assign(components, components879fec),
territoryOptions: Object.assign(territoryOptions, territoryOptions),
instrumentPreview: Object.assign(instrumentPreview, instrumentPreview),
share: Object.assign(share, share),
}

export default admin