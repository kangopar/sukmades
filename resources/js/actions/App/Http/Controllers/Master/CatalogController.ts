import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../../wayfinder'
/**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
export const education = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: education.url(options),
    method: 'get',
})

education.definition = {
    methods: ["get","head"],
    url: '/admin/master/pendidikan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
education.url = (options?: RouteQueryOptions) => {
    return education.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
education.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: education.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
education.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: education.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
    const educationForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: education.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
        educationForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: education.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\CatalogController::education
 * @see app/Http/Controllers/Master/CatalogController.php:23
 * @route '/admin/master/pendidikan'
 */
        educationForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: education.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    education.form = educationForm
/**
* @see \App\Http\Controllers\Master\CatalogController::storeEducation
 * @see app/Http/Controllers/Master/CatalogController.php:28
 * @route '/admin/master/pendidikan'
 */
export const storeEducation = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeEducation.url(options),
    method: 'post',
})

storeEducation.definition = {
    methods: ["post"],
    url: '/admin/master/pendidikan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::storeEducation
 * @see app/Http/Controllers/Master/CatalogController.php:28
 * @route '/admin/master/pendidikan'
 */
storeEducation.url = (options?: RouteQueryOptions) => {
    return storeEducation.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::storeEducation
 * @see app/Http/Controllers/Master/CatalogController.php:28
 * @route '/admin/master/pendidikan'
 */
storeEducation.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeEducation.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::storeEducation
 * @see app/Http/Controllers/Master/CatalogController.php:28
 * @route '/admin/master/pendidikan'
 */
    const storeEducationForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeEducation.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::storeEducation
 * @see app/Http/Controllers/Master/CatalogController.php:28
 * @route '/admin/master/pendidikan'
 */
        storeEducationForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeEducation.url(options),
            method: 'post',
        })
    
    storeEducation.form = storeEducationForm
/**
* @see \App\Http\Controllers\Master\CatalogController::updateEducation
 * @see app/Http/Controllers/Master/CatalogController.php:33
 * @route '/admin/master/pendidikan/{code}'
 */
export const updateEducation = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateEducation.url(args, options),
    method: 'post',
})

updateEducation.definition = {
    methods: ["post"],
    url: '/admin/master/pendidikan/{code}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::updateEducation
 * @see app/Http/Controllers/Master/CatalogController.php:33
 * @route '/admin/master/pendidikan/{code}'
 */
updateEducation.url = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { code: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    code: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        code: args.code,
                }

    return updateEducation.definition.url
            .replace('{code}', parsedArgs.code.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::updateEducation
 * @see app/Http/Controllers/Master/CatalogController.php:33
 * @route '/admin/master/pendidikan/{code}'
 */
updateEducation.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateEducation.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::updateEducation
 * @see app/Http/Controllers/Master/CatalogController.php:33
 * @route '/admin/master/pendidikan/{code}'
 */
    const updateEducationForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateEducation.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::updateEducation
 * @see app/Http/Controllers/Master/CatalogController.php:33
 * @route '/admin/master/pendidikan/{code}'
 */
        updateEducationForm.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateEducation.url(args, options),
            method: 'post',
        })
    
    updateEducation.form = updateEducationForm
/**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
export const occupation = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: occupation.url(options),
    method: 'get',
})

occupation.definition = {
    methods: ["get","head"],
    url: '/admin/master/pekerjaan',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
occupation.url = (options?: RouteQueryOptions) => {
    return occupation.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
occupation.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: occupation.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
occupation.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: occupation.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
    const occupationForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: occupation.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
        occupationForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: occupation.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\CatalogController::occupation
 * @see app/Http/Controllers/Master/CatalogController.php:38
 * @route '/admin/master/pekerjaan'
 */
        occupationForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: occupation.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    occupation.form = occupationForm
/**
* @see \App\Http\Controllers\Master\CatalogController::storeOccupation
 * @see app/Http/Controllers/Master/CatalogController.php:43
 * @route '/admin/master/pekerjaan'
 */
export const storeOccupation = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeOccupation.url(options),
    method: 'post',
})

storeOccupation.definition = {
    methods: ["post"],
    url: '/admin/master/pekerjaan',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::storeOccupation
 * @see app/Http/Controllers/Master/CatalogController.php:43
 * @route '/admin/master/pekerjaan'
 */
storeOccupation.url = (options?: RouteQueryOptions) => {
    return storeOccupation.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::storeOccupation
 * @see app/Http/Controllers/Master/CatalogController.php:43
 * @route '/admin/master/pekerjaan'
 */
storeOccupation.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeOccupation.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::storeOccupation
 * @see app/Http/Controllers/Master/CatalogController.php:43
 * @route '/admin/master/pekerjaan'
 */
    const storeOccupationForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeOccupation.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::storeOccupation
 * @see app/Http/Controllers/Master/CatalogController.php:43
 * @route '/admin/master/pekerjaan'
 */
        storeOccupationForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeOccupation.url(options),
            method: 'post',
        })
    
    storeOccupation.form = storeOccupationForm
/**
* @see \App\Http\Controllers\Master\CatalogController::updateOccupation
 * @see app/Http/Controllers/Master/CatalogController.php:48
 * @route '/admin/master/pekerjaan/{code}'
 */
export const updateOccupation = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateOccupation.url(args, options),
    method: 'post',
})

updateOccupation.definition = {
    methods: ["post"],
    url: '/admin/master/pekerjaan/{code}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::updateOccupation
 * @see app/Http/Controllers/Master/CatalogController.php:48
 * @route '/admin/master/pekerjaan/{code}'
 */
updateOccupation.url = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { code: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    code: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        code: args.code,
                }

    return updateOccupation.definition.url
            .replace('{code}', parsedArgs.code.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::updateOccupation
 * @see app/Http/Controllers/Master/CatalogController.php:48
 * @route '/admin/master/pekerjaan/{code}'
 */
updateOccupation.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateOccupation.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::updateOccupation
 * @see app/Http/Controllers/Master/CatalogController.php:48
 * @route '/admin/master/pekerjaan/{code}'
 */
    const updateOccupationForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateOccupation.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::updateOccupation
 * @see app/Http/Controllers/Master/CatalogController.php:48
 * @route '/admin/master/pekerjaan/{code}'
 */
        updateOccupationForm.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateOccupation.url(args, options),
            method: 'post',
        })
    
    updateOccupation.form = updateOccupationForm
/**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
export const domicile = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: domicile.url(options),
    method: 'get',
})

domicile.definition = {
    methods: ["get","head"],
    url: '/admin/master/wilayah-administrasi',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
domicile.url = (options?: RouteQueryOptions) => {
    return domicile.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
domicile.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: domicile.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
domicile.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: domicile.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
    const domicileForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: domicile.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
        domicileForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: domicile.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Master\CatalogController::domicile
 * @see app/Http/Controllers/Master/CatalogController.php:53
 * @route '/admin/master/wilayah-administrasi'
 */
        domicileForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: domicile.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    domicile.form = domicileForm
/**
* @see \App\Http\Controllers\Master\CatalogController::storeDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:105
 * @route '/admin/master/wilayah-administrasi'
 */
export const storeDomicile = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDomicile.url(options),
    method: 'post',
})

storeDomicile.definition = {
    methods: ["post"],
    url: '/admin/master/wilayah-administrasi',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::storeDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:105
 * @route '/admin/master/wilayah-administrasi'
 */
storeDomicile.url = (options?: RouteQueryOptions) => {
    return storeDomicile.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::storeDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:105
 * @route '/admin/master/wilayah-administrasi'
 */
storeDomicile.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: storeDomicile.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::storeDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:105
 * @route '/admin/master/wilayah-administrasi'
 */
    const storeDomicileForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: storeDomicile.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::storeDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:105
 * @route '/admin/master/wilayah-administrasi'
 */
        storeDomicileForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: storeDomicile.url(options),
            method: 'post',
        })
    
    storeDomicile.form = storeDomicileForm
/**
* @see \App\Http\Controllers\Master\CatalogController::destroyDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:156
 * @route '/admin/master/wilayah-administrasi/{code}/hapus'
 */
export const destroyDomicile = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: destroyDomicile.url(args, options),
    method: 'post',
})

destroyDomicile.definition = {
    methods: ["post"],
    url: '/admin/master/wilayah-administrasi/{code}/hapus',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::destroyDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:156
 * @route '/admin/master/wilayah-administrasi/{code}/hapus'
 */
destroyDomicile.url = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { code: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    code: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        code: args.code,
                }

    return destroyDomicile.definition.url
            .replace('{code}', parsedArgs.code.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::destroyDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:156
 * @route '/admin/master/wilayah-administrasi/{code}/hapus'
 */
destroyDomicile.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: destroyDomicile.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::destroyDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:156
 * @route '/admin/master/wilayah-administrasi/{code}/hapus'
 */
    const destroyDomicileForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: destroyDomicile.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::destroyDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:156
 * @route '/admin/master/wilayah-administrasi/{code}/hapus'
 */
        destroyDomicileForm.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: destroyDomicile.url(args, options),
            method: 'post',
        })
    
    destroyDomicile.form = destroyDomicileForm
/**
* @see \App\Http\Controllers\Master\CatalogController::updateDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:140
 * @route '/admin/master/wilayah-administrasi/{code}'
 */
export const updateDomicile = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateDomicile.url(args, options),
    method: 'post',
})

updateDomicile.definition = {
    methods: ["post"],
    url: '/admin/master/wilayah-administrasi/{code}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\Master\CatalogController::updateDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:140
 * @route '/admin/master/wilayah-administrasi/{code}'
 */
updateDomicile.url = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { code: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    code: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        code: args.code,
                }

    return updateDomicile.definition.url
            .replace('{code}', parsedArgs.code.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\Master\CatalogController::updateDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:140
 * @route '/admin/master/wilayah-administrasi/{code}'
 */
updateDomicile.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: updateDomicile.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\Master\CatalogController::updateDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:140
 * @route '/admin/master/wilayah-administrasi/{code}'
 */
    const updateDomicileForm = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: updateDomicile.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Master\CatalogController::updateDomicile
 * @see app/Http/Controllers/Master/CatalogController.php:140
 * @route '/admin/master/wilayah-administrasi/{code}'
 */
        updateDomicileForm.post = (args: { code: string | number } | [code: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: updateDomicile.url(args, options),
            method: 'post',
        })
    
    updateDomicile.form = updateDomicileForm
const CatalogController = { education, storeEducation, updateEducation, occupation, storeOccupation, updateOccupation, domicile, storeDomicile, destroyDomicile, updateDomicile }

export default CatalogController