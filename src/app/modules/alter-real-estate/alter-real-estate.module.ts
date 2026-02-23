import { NgModule } from '@angular/core';
import { SharedModule } from '../shared/shared.module';
import { CreatePostComponent } from 'src/app/components/create-post/create-post.component';
import { EditPostComponent } from 'src/app/components/edit-post/edit-post.component';
@NgModule({
  declarations: [CreatePostComponent, EditPostComponent],
  imports: [
    SharedModule
  ]
})
export class AlterRealEstateModule { }
