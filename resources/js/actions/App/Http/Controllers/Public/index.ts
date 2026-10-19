import PublicHomeController from './PublicHomeController'
import VisitController from './VisitController'
import PublicFaqController from './PublicFaqController'
import PublicCatalogController from './PublicCatalogController'
import PublicDirectoryController from './PublicDirectoryController'
const Public = {
    PublicHomeController: Object.assign(PublicHomeController, PublicHomeController),
VisitController: Object.assign(VisitController, VisitController),
PublicFaqController: Object.assign(PublicFaqController, PublicFaqController),
PublicCatalogController: Object.assign(PublicCatalogController, PublicCatalogController),
PublicDirectoryController: Object.assign(PublicDirectoryController, PublicDirectoryController),
}

export default Public