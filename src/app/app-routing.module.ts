import { NgModule } from '@angular/core';
import { RouterModule, Routes } from '@angular/router';
import { LoginComponent } from './components/login/login.component';
import { RegisterComponent } from './components/register/register/register.component';
import { AuthGuard } from './guards/auth.guard';
import {HomeComponent} from './components/home/home.component';
import {RealEstateComponent} from "../app/components/real-estate/real-estate.component"
import {CreatePostComponent} from "../app/components/create-post/create-post.component"
import { EditPostComponent } from './components/edit-post/edit-post.component';
import { UserProfileComponent } from "./components/user-profile/user-profile.component"
import { visitorGuard } from './guards/visitor.guard';
const routes: Routes = [
    {
    path:"",
    component:HomeComponent,
        data: { showInHeader: true, label: 'Home' },
            loadChildren: () => import('./modules/home/home.module').then(m => m.HomeModule)


  },
  {
    path: 'login', 
    component: LoginComponent,
    canActivate: [visitorGuard],
        data: { showInHeader: true, label: 'Login', hideWhenAuth: true }
 ,loadChildren: () => import('./modules/login-register/login-register.module').then(m => m.LoginModule)

  },

  {
    path: 'register', 
    component: RegisterComponent,
    canActivate: [visitorGuard],
        data: { showInHeader: true, label: 'Register', hideWhenAuth: true }
,  loadChildren: () => import('./modules/login-register/login-register.module').then(m => m.LoginModule)

  },
 
 

  {
      path: 'openApartment/:id', 
    component: RealEstateComponent,
        data: { showInHeader: false }
        , loadChildren: () => import('./modules/single-real-estate/single-real-estate.module').then(m => m.SingleRealEstateModule)


  },
    {
      path: 'createPost', 
    component: CreatePostComponent,
        canActivate: [AuthGuard],
            data: { showInHeader: true, label: 'Create Post', requiresAuth: true }
        , loadChildren: () => import('./modules/alter-real-estate/alter-real-estate.module').then(m => m.AlterRealEstateModule)

  },
      {
      path: 'editPost/:id', 
    component: EditPostComponent,
        canActivate: [AuthGuard],
            data: { showInHeader: false }
        , loadChildren: () => import('./modules/alter-real-estate/alter-real-estate.module').then(m => m.AlterRealEstateModule)

  },
  {
  
          path: 'profile', 
    component: UserProfileComponent,
        canActivate: [AuthGuard],
            data: { showInHeader: true, label: 'Profile', requiresAuth: true }
, loadChildren: () => import('./modules/profile/profile.module').then(m => m.ProfileModule)

  }
  

];

@NgModule({
  imports: [RouterModule.forRoot(routes)],
  exports: [RouterModule]
})
export class AppRoutingModule { }
